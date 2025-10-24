const salvarRegistro = document.getElementById('salvarRegistro');
const botaoPesquisarCliente = document.getElementById('btnPesquisarCliente');
const campoPesquisaCliente = document.getElementById('pesquisaCliente');
const tabelaClientes = document.getElementById('tabelaClientes');

const salvarUsuario = document.getElementById('salvarUsuario');
const tabelaUsuarios = document.getElementById('tabelaUsuarios');

async function InsertCliente() {
  const form = document.getElementById('formCliente');
  if (!form) { alert('Formulário de cliente não encontrado!'); return; }

  const formData = new FormData(form);

  try {
    const response = await fetch('controllercliente.php', { method: 'POST', body: formData });
    if (!response.ok) throw new Error(`Erro: ${response.status}`);

    const resultado = await response.json();
    alert(resultado.msg || 'Cliente salvo com sucesso!');
    form.reset();
    await PesquisarCliente(); 

  } catch (error) {
    alert('Erro ao salvar cliente: ' + error.message);
  }
}

async function PesquisarCliente() {
  const pesquisa = campoPesquisaCliente.value.trim();
  const formData = new FormData();
  formData.append('pesquisa', pesquisa);

  try {
    const response = await fetch('controllerpesquisa.php', { method: 'POST', body: formData });
    if (!response.ok) throw new Error(`Erro: ${response.status}`);

    const json = await response.json();
    if (!json.status) throw new Error(json.msg || 'Erro desconhecido');

    const dados = json.data;
    if (!dados || dados.length === 0) {
      tabelaClientes.innerHTML = `<tr><td colspan="3" class="text-center text-muted">Nenhum registro encontrado.</td></tr>`;
      return;
    }

    let html = '';
    dados.forEach(cliente => {
      html += `<tr>
        <td>${cliente.id}</td>
        <td>${cliente.nome_completo}</td>
        <td>${cliente.cpf}</td>
      </tr>`;
    });
    tabelaClientes.innerHTML = html;

  } catch (error) {
    alert('Erro na pesquisa de clientes: ' + error.message);
  }
}

async function InsertUsuario() {
  const form = document.getElementById('formUsuario');
  if (!form) { alert('Formulário de usuário não encontrado!'); return; }

  const formData = new FormData(form);

  try {
    const response = await fetch('controllerusuario.php', { method: 'POST', body: formData });
    if (!response.ok) throw new Error(`Erro: ${response.status}`);

    const resultado = await response.json();
    alert(resultado.msg);

    if (resultado.status) form.reset();
    await PesquisarUsuarios(); 

  } catch (error) {
    alert('Erro ao cadastrar usuário: ' + error.message);
  }
}

async function PesquisarUsuarios() {
  try {
    const response = await fetch('controllerusuario.php', { method: 'POST' });
    if (!response.ok) throw new Error(`Erro: ${response.status}`);

    const json = await response.json();
    if (!json.status) throw new Error(json.msg || 'Erro desconhecido');

    const dados = json.data || [];
    if (!dados.length) {
      tabelaUsuarios.innerHTML = `<tr><td colspan="4" class="text-center text-muted">Nenhum usuário cadastrado.</td></tr>`;
      return;
    }

    let html = '';
    dados.forEach(user => {
      html += `<tr>
        <td>${user.id}</td>
        <td>${user.nome_completo}</td>
        <td>${user.cpf}</td>
        <td>${user.email}</td>
      </tr>`;
    });
    tabelaUsuarios.innerHTML = html;

  } catch (error) {
    alert('Erro ao buscar usuários: ' + error.message);
  }
}

if (salvarRegistro) {
  salvarRegistro.addEventListener('click', e => { e.preventDefault(); InsertCliente(); });
}

if (botaoPesquisarCliente) {
  botaoPesquisarCliente.addEventListener('click', e => { e.preventDefault(); PesquisarCliente(); });
}

if (salvarUsuario) {
  salvarUsuario.addEventListener('click', e => { e.preventDefault(); InsertUsuario(); });
}

document.addEventListener('DOMContentLoaded', () => {
  PesquisarCliente();
  PesquisarUsuarios();
});