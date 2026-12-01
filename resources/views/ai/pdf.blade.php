<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Sprint Backlog — {{ $aplicativo }}</title>
    <style>
        @page { margin: 1.5cm; }
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            color: #1E293B;
            line-height: 1.55;
            font-size: 11pt;
            max-width: 900px;
            margin: 0 auto;
            padding: 24px;
            background: #FFFFFF;
        }
        .print-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #EEF2FF;
            border: 1px solid #C7D2FE;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
        }
        .btn-print {
            background: #4F46E5;
            color: #FFFFFF;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 3px solid #4F46E5;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-box h1 {
            margin: 0;
            color: #312E81;
            font-size: 20pt;
        }
        .meta {
            text-align: right;
            font-size: 9.5pt;
            color: #475569;
        }
        .user-info {
            background: #EEF2FF;
            border-left: 4px solid #4F46E5;
            padding: 10px 14px;
            margin-bottom: 22px;
            font-size: 10pt;
        }
        .markdown-body h1, .markdown-body h2 {
            color: #312E81;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 4px;
            margin-top: 22px;
        }
        .markdown-body h3 {
            color: #4F46E5;
            margin-top: 18px;
        }
        .markdown-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0;
        }
        .markdown-body th, .markdown-body td {
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            text-align: left;
        }
        .markdown-body th {
            background: #EDF2F7;
        }
        .footer {
            margin-top: 32px;
            padding-top: 10px;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            font-size: 8.5pt;
            color: #64748B;
        }
        @media print {
            .print-toolbar { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <span><strong>Vista Previa de Reporte</strong> · Usa el botón para guardar como PDF o imprimir.</span>
        <button type="button" class="btn-print" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>

    <div class="header-box">
        <div>
            <h1>Sprint Backlog — Informe UX</h1>
            <div style="color: #475569;">{{ $aplicativo }}</div>
        </div>
        <div class="meta">
            <strong>Grupo 4 HCI · UTA (FISEI)</strong><br>
            Generado: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="user-info">
        <strong>Responsable:</strong> {{ auth()->user()->name ?? 'Asistente IA' }} ({{ auth()->user()->email ?? 'n/a' }})<br>
        <strong>Rol:</strong> {{ auth()->user()->role ?? 'evaluator' }} · Scrum Master / Analista IHC
    </div>

    <div class="markdown-body">
        {!! $content !!}
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Usability Test Dashboard · Grupo 4 HCI · Universidad Técnica de Ambato
    </div>
</body>
</html>
