<!DOCTYPE html>
<html>
<head>
    <title>Seleccionar Diagnóstico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .list-group-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }
        .diagnostico-code {
            font-family: monospace;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h4 class="mb-4">Seleccionar Diagnóstico</h4>
        
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar diagnóstico..." 
                   value="{{ request('q') }}" autofocus>
        </div>
        
        @if($diagnosticos->isEmpty())
            <div class="alert alert-warning">No se encontraron diagnósticos</div>
        @else
            <div class="list-group" id="diagnosticosList">
                @foreach($diagnosticos as $diag)
                    <a href="javascript:void(0)" 
                       class="list-group-item list-group-item-action" 
                       onclick="seleccionarDiagnostico('{{ $diag->codigo1 }}', '{{ $diag->nombre1 }}')">
                        <div>
                            <span class="diagnostico-code">{{ $diag->codigo0 }}.{{ $diag->codigo1 }}</span> - 
                            <strong>{{ $diag->nombre0 }}</strong>
                        </div>
                        <div class="ms-3 text-muted">{{ $diag->nombre1 }}</div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        // Script corregido para la página de búsqueda
function seleccionarDiagnostico(codigo, nombre) {
    if(window.opener) {
        const tipo = '{{ $tipo }}'; // 'b', 's', 'b2' o 's2'
        const numero = '{{ $numero }}';
        const cita = '{{ $cita ?? "" }}';
        
        console.log('Seleccionando:', {tipo, numero, cita, codigo, nombre});
        
        // Determinar qué función llamar basado en el tipo
        if(tipo === 'b' || tipo === 's') {
            // Para el primer formulario (diagnóstico inicial)
            console.log('Llamando actualizarDiagnostico para primer formulario');
            window.opener.actualizarDiagnostico(tipo, numero, codigo, nombre);
        } else if(tipo === 'b2' || tipo === 's2') {
            // Para el segundo formulario (seguimiento)
            console.log('Llamando actualizarDiagnostico2 para segundo formulario');
            const tipoBase = tipo.replace('2', ''); // 'b2' -> 'b', 's2' -> 's'
            window.opener.actualizarDiagnostico2(tipoBase, numero, cita, codigo, nombre);
        }
        
        window.close();
    }
}

// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    const items = document.querySelectorAll('.list-group-item');
    
    let hasResults = false;
    
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if(text.includes(term)) {
            item.style.display = 'block';
            hasResults = true;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Mostrar mensaje si no hay resultados
    const noResultsMsg = document.getElementById('noResults');
    if(!hasResults && items.length > 0) {
        if(!noResultsMsg) {
            const msg = document.createElement('div');
            msg.id = 'noResults';
            msg.className = 'alert alert-info mt-3';
            msg.textContent = 'No se encontraron diagnósticos con ese criterio';
            document.querySelector('.container').appendChild(msg);
        }
    } else if(noResultsMsg) {
        noResultsMsg.remove();
    }
});

// Permitir búsqueda al presionar Enter
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if(e.key === 'Enter' && this.value.trim()) {
        // Recargar con nuevo término de búsqueda
        const url = new URL(window.location.href);
        url.searchParams.set('q', this.value.trim());
        window.location.href = url.toString();
    }
});
    </script>
</body>
</html>