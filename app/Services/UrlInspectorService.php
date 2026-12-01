<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class UrlInspectorService
{
    /**
     * Inspecciona una URL web de forma segura para extraer señales reales de UI/UX,
     * estructura semántica, accesibilidad POUR/WCAG y componentes interactivos.
     * Si se provee $rawHtml (ej. pantalla autenticada o SPA renderizada desde el navegador),
     * analiza directamente ese DOM sin necesidad de enviar contraseñas.
     */
    public function inspect(string $url, ?string $rawHtml = null): array
    {
        $url = trim($url);
        $baseResult = [
            'url' => $url,
            'reachable' => false,
            'source_mode' => 'http',
            'is_spa_shell' => false,
            'spa_notice' => null,
            'http_status' => null,
            'error' => null,
            'title' => null,
            'lang' => null,
            'has_viewport' => false,
            'meta_description' => null,
            'headings' => ['h1' => 0, 'h2' => 0, 'h3' => 0, 'total' => 0, 'h1_texts' => []],
            'landmarks' => ['header' => 0, 'nav' => 0, 'main' => 0, 'footer' => 0, 'aside' => 0, 'aria_roles' => 0],
            'has_skip_link' => false,
            'images' => ['total' => 0, 'without_alt' => 0],
            'forms' => ['forms_count' => 0, 'inputs_total' => 0, 'inputs_without_label' => 0, 'required_marked' => 0],
            'interactive' => [
                'buttons_total' => 0,
                'buttons_without_name' => 0,
                'links_total' => 0,
                'links_empty' => 0,
                'links_vague' => 0,
                'positive_tabindex' => 0,
            ],
            'media' => ['videos' => 0, 'audios' => 0, 'tracks' => 0, 'iframes' => 0, 'canvas_or_svg' => 0],
            'navigation_items' => [],
            'text_excerpt' => '',
            'auto_alerts' => [],
        ];

        $parsed = parse_url($url);
        $scheme = strtolower($parsed['scheme'] ?? '');
        $host = strtolower($parsed['host'] ?? '');

        if (!in_array($scheme, ['http', 'https'], true) || empty($host)) {
            $baseResult['error'] = 'URL inválida. Debe iniciar con http:// o https://.';
            return $baseResult;
        }

        // Si el evaluador adjuntó o pegó el HTML renderizado (ideal para páginas con login o SPA)
        if ($rawHtml !== null && trim($rawHtml) !== '') {
            $baseResult['source_mode'] = 'html_renderizado';
            $baseResult['http_status'] = 200;
            return $this->analyzeHtml($rawHtml, $baseResult);
        }

        // Protección básica contra SSRF en hosts locales/privados (salvo en entorno de pruebas con Http::fake)
        if (!app()->runningUnitTests() && $this->isPrivateHost($host)) {
            $baseResult['error'] = 'Por seguridad no se escanean direcciones internas/locales desde el servidor; se aplicará evaluación analítica por contexto y tareas.';
            return $baseResult;
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'UsabilityHCI-Evaluator/1.0 (+UTA FISEI IHC)',
                'Accept' => 'text/html,application/xhtml+xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'es-EC,es;q=0.9,en;q=0.8',
            ])
                ->timeout(12)
                ->withOptions(['allow_redirects' => true, 'verify' => false])
                ->get($url);

            $baseResult['http_status'] = $response->status();

            if (!$response->successful()) {
                $baseResult['error'] = "La página respondió con estado HTTP {$response->status()}.";
                return $baseResult;
            }

            $html = (string) $response->body();
            if (trim($html) === '') {
                $baseResult['error'] = 'La página devolvió contenido vacío.';
                return $baseResult;
            }

            return $this->analyzeHtml($html, $baseResult);
        } catch (\Throwable $e) {
            $baseResult['error'] = 'No se pudo descargar el HTML directamente (' . Str::limit($e->getMessage(), 120) . '). Se generará la evaluación con contexto y heurísticas IHC.';
            return $baseResult;
        }
    }

    public function analyzeHtml(string $html, array $result): array
    {
        $result['reachable'] = true;

        $previousState = libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $loaded = @$dom->loadHTML('<?xml encoding="utf-8" ?>' . mb_substr($html, 0, 500000));
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        if (!$loaded) {
            $result['error'] = 'El HTML recibido no pudo ser analizado completamente.';
            return $result;
        }

        $xpath = new DOMXPath($dom);

        // Lang
        $htmlEl = $dom->getElementsByTagName('html')->item(0);
        if ($htmlEl && $htmlEl->hasAttribute('lang')) {
            $result['lang'] = trim($htmlEl->getAttribute('lang'));
        }

        // Title
        $titleNode = $dom->getElementsByTagName('title')->item(0);
        if ($titleNode) {
            $result['title'] = trim(preg_replace('/\s+/', ' ', $titleNode->textContent));
        }

        // Meta viewport & description
        foreach ($dom->getElementsByTagName('meta') as $meta) {
            $name = strtolower(trim($meta->getAttribute('name')));
            if ($name === 'viewport') {
                $result['has_viewport'] = true;
            } elseif ($name === 'description') {
                $result['meta_description'] = trim($meta->getAttribute('content'));
            }
        }

        // Headings
        foreach (['h1', 'h2', 'h3'] as $tag) {
            $nodes = $dom->getElementsByTagName($tag);
            $result['headings'][$tag] = $nodes->length;
            $result['headings']['total'] += $nodes->length;
            if ($tag === 'h1') {
                foreach ($nodes as $n) {
                    $txt = trim(preg_replace('/\s+/', ' ', $n->textContent));
                    if ($txt !== '') {
                        $result['headings']['h1_texts'][] = Str::limit($txt, 90);
                    }
                }
            }
        }

        // Landmarks
        foreach (['header', 'nav', 'main', 'footer', 'aside'] as $lm) {
            $result['landmarks'][$lm] = $dom->getElementsByTagName($lm)->length;
        }
        $result['landmarks']['aria_roles'] = $xpath->query('//*[@role]')->length;

        // Skip link
        $skipNodes = $xpath->query('//a[contains(translate(@href, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "#main") or contains(translate(@href, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "#content") or contains(translate(., "ABCDEFGHIJKLMNOPQRSTUVWXYZÁÉÍÓÚ", "abcdefghijklmnopqrstuvwxyzáéíóú"), "saltar") or contains(translate(., "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "skip")]');
        $result['has_skip_link'] = $skipNodes && $skipNodes->length > 0;

        // Images & alt
        $imgs = $dom->getElementsByTagName('img');
        $result['images']['total'] = $imgs->length;
        foreach ($imgs as $img) {
            if (!$img->hasAttribute('alt')) {
                $result['images']['without_alt']++;
            }
        }

        // Forms & labels
        $result['forms']['forms_count'] = $dom->getElementsByTagName('form')->length;
        $labelForIds = [];
        foreach ($dom->getElementsByTagName('label') as $lbl) {
            $for = trim($lbl->getAttribute('for'));
            if ($for !== '') {
                $labelForIds[$for] = true;
            }
        }

        $controls = $xpath->query('//input[not(@type="hidden") and not(@type="submit") and not(@type="button") and not(@type="reset")] | //select | //textarea');
        $result['forms']['inputs_total'] = $controls ? $controls->length : 0;
        if ($controls) {
            foreach ($controls as $ctrl) {
                $id = trim($ctrl->getAttribute('id'));
                $hasAria = trim($ctrl->getAttribute('aria-label')) !== '' || trim($ctrl->getAttribute('aria-labelledby')) !== '';
                $wrappedByLabel = $ctrl->parentNode && strtolower($ctrl->parentNode->nodeName) === 'label';
                $hasForLabel = $id !== '' && isset($labelForIds[$id]);

                if (!$hasAria && !$wrappedByLabel && !$hasForLabel) {
                    $result['forms']['inputs_without_label']++;
                }
                if ($ctrl->hasAttribute('required') || $ctrl->getAttribute('aria-required') === 'true') {
                    $result['forms']['required_marked']++;
                }
            }
        }

        // Buttons & Links
        $buttons = $dom->getElementsByTagName('button');
        $result['interactive']['buttons_total'] = $buttons->length;
        foreach ($buttons as $btn) {
            $text = trim(preg_replace('/\s+/', ' ', $btn->textContent));
            $aria = trim($btn->getAttribute('aria-label') ?: $btn->getAttribute('title'));
            if ($text === '' && $aria === '') {
                $result['interactive']['buttons_without_name']++;
            }
        }

        $vagueTexts = ['clic aquí', 'click aquí', 'click here', 'aquí', 'ver más', 'más', 'leer más', 'here', 'more', 'ir'];
        $links = $dom->getElementsByTagName('a');
        $result['interactive']['links_total'] = $links->length;
        foreach ($links as $a) {
            $text = trim(preg_replace('/\s+/', ' ', $a->textContent));
            $aria = trim($a->getAttribute('aria-label') ?: $a->getAttribute('title'));
            if ($text === '' && $aria === '') {
                $result['interactive']['links_empty']++;
            } elseif (in_array(mb_strtolower($text), $vagueTexts, true)) {
                $result['interactive']['links_vague']++;
            }
        }

        $posTab = $xpath->query('//*[@tabindex and number(@tabindex) > 0]');
        $result['interactive']['positive_tabindex'] = $posTab ? $posTab->length : 0;

        // Navigation items sample
        $navLinks = $xpath->query('//nav//a | //header//a');
        $navItems = [];
        if ($navLinks) {
            foreach ($navLinks as $nl) {
                $txt = trim(preg_replace('/\s+/', ' ', $nl->textContent));
                if ($txt !== '' && mb_strlen($txt) <= 40 && !in_array($txt, $navItems, true)) {
                    $navItems[] = $txt;
                    if (count($navItems) >= 8) {
                        break;
                    }
                }
            }
        }
        $result['navigation_items'] = $navItems;

        // Media & Canvas/SVG
        $result['media']['videos'] = $dom->getElementsByTagName('video')->length;
        $result['media']['audios'] = $dom->getElementsByTagName('audio')->length;
        $result['media']['tracks'] = $dom->getElementsByTagName('track')->length;
        $result['media']['iframes'] = $dom->getElementsByTagName('iframe')->length;
        $result['media']['canvas_or_svg'] = $dom->getElementsByTagName('canvas')->length + $dom->getElementsByTagName('svg')->length;

        // Clean text excerpt (remove script/style)
        $hasScript = $dom->getElementsByTagName('script')->length > 0;
        foreach (['script', 'style', 'noscript'] as $removeTag) {
            $nodes = $dom->getElementsByTagName($removeTag);
            for ($i = $nodes->length - 1; $i >= 0; $i--) {
                $n = $nodes->item($i);
                if ($n && $n->parentNode) {
                    $n->parentNode->removeChild($n);
                }
            }
        }
        $body = $dom->getElementsByTagName('body')->item(0);
        $plain = $body ? trim(preg_replace('/\s+/', ' ', $body->textContent)) : '';
        $result['text_excerpt'] = Str::limit($plain, 1200);

        // Detectar si la respuesta es un cascarón SPA (React / Angular / Vue) sin contenido renderizado
        $isSpaShell = ($result['source_mode'] ?? 'http') === 'http'
            && $hasScript
            && mb_strlen($plain) < 40
            && $result['interactive']['links_total'] === 0
            && $result['interactive']['buttons_total'] === 0
            && $result['headings']['total'] === 0;

        $result['is_spa_shell'] = $isSpaShell;
        if ($isSpaShell) {
            $result['spa_notice'] = 'Esta página es una aplicación dinámica (SPA como React, Angular o Vue) o requiere inicio de sesión: el servidor entrega un cascarón vacío hasta que se ejecuta en el navegador. Para auditar sus botones, menús y formularios reales, inicia sesión en Chrome/Edge, copia el HTML renderizado (F12 → clic derecho en <html> → Copy outerHTML) o sube el archivo .html guardado.';
        }

        // Automated Alerts
        $alerts = [];
        if (empty($result['lang'])) {
            $alerts[] = 'Falta el atributo lang en <html> (afecta a lectores de pantalla y síntesis de voz).';
        }
        if (!$result['has_viewport']) {
            $alerts[] = 'No se detectó <meta name="viewport"> (compromete la responsividad móvil y el zoom al 200%).';
        }
        if ($result['headings']['h1'] === 0) {
            $alerts[] = 'No existe un encabezado principal <h1> para jerarquía visual y navegación por lector de pantalla.';
        } elseif ($result['headings']['h1'] > 1) {
            $alerts[] = "Se detectaron {$result['headings']['h1']} etiquetas <h1>; se recomienda un solo <h1> principal por página.";
        }
        if ($result['landmarks']['main'] === 0) {
            $alerts[] = 'No se encontró región semántica <main> para orientar a usuarios con discapacidad visual/teclado.';
        }
        if (!$result['has_skip_link']) {
            $alerts[] = 'No se detectó enlace "Saltar al contenido principal" (skip-link) para usuarios de teclado/motricidad reducida.';
        }
        if ($result['images']['without_alt'] > 0) {
            $alerts[] = "{$result['images']['without_alt']} de {$result['images']['total']} imágenes no tienen atributo alt (barrera crítica para personas ciegas).";
        }
        if ($result['forms']['inputs_without_label'] > 0) {
            $alerts[] = "{$result['forms']['inputs_without_label']} de {$result['forms']['inputs_total']} campos de formulario carecen de <label> o aria-label asociado.";
        }
        if ($result['interactive']['buttons_without_name'] > 0) {
            $alerts[] = "{$result['interactive']['buttons_without_name']} botones no tienen nombre accesible (texto o aria-label).";
        }
        if ($result['interactive']['links_empty'] > 0 || $result['interactive']['links_vague'] > 0) {
            $alerts[] = "Se detectaron {$result['interactive']['links_empty']} enlaces vacíos y {$result['interactive']['links_vague']} enlaces ambiguos (ej. 'clic aquí' / 'ver más').";
        }
        if (($result['media']['videos'] > 0 || $result['media']['audios'] > 0) && $result['media']['tracks'] === 0) {
            $alerts[] = 'Hay contenido multimedia sin pistas <track> de subtítulos (barrera para personas con discapacidad auditiva).';
        }
        if ($result['interactive']['positive_tabindex'] > 0) {
            $alerts[] = "Uso de tabindex positivo ({$result['interactive']['positive_tabindex']} elementos) que rompe el orden natural de tabulación.";
        }
        $result['auto_alerts'] = $alerts;

        return $result;
    }

    protected function isPrivateHost(string $host): bool
    {
        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return true;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }
        return false;
    }
}
