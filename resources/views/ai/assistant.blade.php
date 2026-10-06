@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Captura de Observaciones</h5>
                </div>
                <div class="card-body">
                    <form id="aiForm">
                        @csrf
                        <div class="mb-3">
                            <label for="observations" class="form-label">Notas de la Prueba de Usabilidad</label>
                            <textarea class="form-control" id="observations" name="observations" rows="10" placeholder="Ej. El usuario se demoró mucho en encontrar el botón de guardar. Hubo un error de validación que no se mostró claramente..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="btnAnalyze">
                            <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner" role="status" aria-hidden="true"></span>
                            Analizar con IA (Gemini)
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Resultados y Backlog Sugerido</h5>
                </div>
                <div class="card-body" id="resultContainer">
                    <p class="text-muted text-center my-5">Los resultados estructurados aparecerán aquí...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('aiForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnAnalyze');
    const spinner = document.getElementById('loadingSpinner');
    const container = document.getElementById('resultContainer');
    const observations = document.getElementById('observations').value;
    
    if (observations.length < 10) {
        alert('Por favor ingresa más detalles sobre la prueba.');
        return;
    }

    btn.disabled = true;
    spinner.classList.remove('d-none');
    container.innerHTML = '<div class="text-center my-5"><div class="spinner-grow text-primary" role="status"></div><p class="mt-2">Interpretando hallazgos...</p></div>';

    try {
        const response = await fetch('{{ route('ai.analyze') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ observations: observations })
        });

        const data = await response.json();
        
        let html = `<div class="alert alert-info"><strong>Resumen Ejecutivo:</strong> ${data.summary}</div>`;
        
        if(data.findings && data.findings.length > 0) {
            data.findings.forEach((finding, index) => {
                let badgeClass = finding.severity === 'CRITICAL' ? 'bg-danger' : (finding.severity === 'MAJOR' ? 'bg-warning text-dark' : 'bg-secondary');
                
                let criteriaHtml = '';
                if (finding.suggestedUserStory.acceptanceCriteria) {
                    finding.suggestedUserStory.acceptanceCriteria.forEach(c => {
                        criteriaHtml += `<li>${c}</li>`;
                    });
                }

                html += `
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body bg-light">
                        <div class="d-flex justify-content-between">
                            <h6>${finding.category}</h6>
                            <span class="badge ${badgeClass}">${finding.severity}</span>
                        </div>
                        <p class="mb-1 small text-muted"><strong>Heurística:</strong> ${finding.heuristic}</p>
                        <p class="mb-3">${finding.description}</p>
                        
                        <div class="bg-white p-3 border rounded">
                            <strong>Historia de Usuario Sugerida:</strong><br>
                            <em>Como</em> ${finding.suggestedUserStory.asA},<br>
                            <em>quiero</em> ${finding.suggestedUserStory.iWant},<br>
                            <em>para</em> ${finding.suggestedUserStory.soThat}.<br><br>
                            <strong>Criterios de Aceptación:</strong>
                            <ul class="mb-0">
                                ${criteriaHtml}
                            </ul>
                        </div>
                        <button class="btn btn-sm btn-outline-success mt-2 w-100">Enviar a Kanban</button>
                    </div>
                </div>
                `;
            });
        }

        container.innerHTML = html;
    } catch (error) {
        container.innerHTML = `<div class="alert alert-danger">Error al conectar con el servidor de IA. ${error.message}</div>`;
    } finally {
        btn.disabled = false;
        spinner.classList.add('d-none');
    }
});
</script>
@endsection
