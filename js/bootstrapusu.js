async function CadastrarUsuario() {
  const form = document.getElementById('formUsuario');
  const formData = new FormData(form);

  try {
    const response = await fetch('controllerusuario.php', {
      method: 'POST',
      body: formData
    });

    const resultado = await response.json();
    alert(resultado.msg);

    if (resultado.status) {
      form.reset();
    }

  } catch (error) {
    alert('Erro ao cadastrar: ' + error.message);
  }
}