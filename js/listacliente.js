const salvarRegistro = document.getElementById('salvarRegistro');

const botaoPesquisar = document.getElementById('btnPesquisar');

const campoPesquisa = document.getElementById('pesquisa');
const excluirRegistro = document.getElementById('excluirRegistro');

async function Insert() {
  const form = document.getElementById('form');

  if (!form) {
    alert('Formulário com os dados não foi encontrado!');
    return;
  }
  const formData = new FormData(form);

  const options = {
    method: 'POST',
    body: formData,
    mode: 'cors',
    cache: 'default'
  };

  try {
    const response = await fetch('controllercliente.php', options);
    if (!response.ok) {
      throw new Error(`Erro: ${response.status}`);
    }
    const resultado = await response.json();
    alert(resultado.msg);
    form.reset();
  } catch (error) {
    alert('Erro ao salvar os dados: ' + error.message);
  }
}
async function Pesquisar() {
  const pesquisa = campoPesquisa.value.trim();
  const formData = new FormData();
  formData.append('pesquisa', pesquisa);

  const options = {
    method: 'POST',
    body: formData,
    mode: 'cors',
    cache: 'default'
  };
  try {
    const response = await fetch('controllerpesquisa.php', options);
    if (!response.ok) {
      throw new Error(`Erro: ${response.status}`);
    }
    const dados = await response.json();

    if (dados.length === 0) {
      alert('Nenhum registro encontrado.');
      return;
    }
    let html = '';
    dados.data.forEach(element => {
      html += `
        <tr id="linha_${element.id}">
          <td>${element.id}</td>
          <td>${element.nome_completo}</td>
          <td>${element.cpf}</td>
          <td>
            <button type="button" onclick="RemoverCliente(${element.id});" class="btn btn-danger">Excluir</button>
          </td>
        </tr>
      `;
    });
    document.getElementById('listaCliente').innerHTML = '';
    document.getElementById('listaCliente').innerHTML = html;
  } catch (error) {
    alert('Erro na pesquisa: ' + error.message);
  }
}
async function RemoverCliente(id) {
  document.getElementById('id_cliente').value = id;
  $('#excluirRegistroCliente').modal('show');
}
if (salvarRegistro) {
  salvarRegistro.addEventListener('click', async (e) => {
    e.preventDefault();
    await Insert();
  });
}
if (botaoPesquisar) {
  botaoPesquisar.addEventListener('click', async (e) => {
    e.preventDefault();
    await Pesquisar();
  });
}
campoPesquisa.addEventListener('keypress', async () => {
  await Pesquisar();
});
excluirRegistro.addEventListener('click', async (e) => {
  const form = document.getElementById('form');
  const formData = new FormData(form);
  const options = {
    method: 'POST',
    body: formData,
    mode: 'cors',
    cache: 'default'
  };
  const response = await fetch('controllerexcluircliente.php', options);
  if (!response.status) {
    alert('Erro ao excluir o registro.');
    return;
  }
  $('#linha_' + document.getElementById('id_cliente').value).remove();
  $('#excluirRegistroCliente').modal('hide');
});
document.addEventListener('DOMContentLoaded', async () => {
  await Pesquisar();
});