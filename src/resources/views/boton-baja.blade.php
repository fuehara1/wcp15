<!-- Botón -->
<button id="btnBaja" class="btn btn-danger">
  Botón de Baja
</button>

<script>
document.getElementById('btnBaja').addEventListener('click', async () => {
  const btn = document.getElementById('btnBaja');
  btn.disabled = true;

  try {
    const res = await fetch("{{ route('baja.solicitar') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({}) // por ahora no enviamos más datos
    });

    const data = await res.json();

    if (!res.ok || !data.ok) {
      alert(data.mensaje || 'No se pudo enviar la solicitud de baja.');
    } else {
      alert('Tu número de trámite es: ' + data.numero_tramite);
    }
  } catch (e) {
    alert('Error de red al solicitar la baja.');
  } finally {
    btn.disabled = false;
  }
});
</script>
