const q = document.getElementById('q');
const field = document.getElementById('field');
const btnSearch = document.getElementById('btn-search');
const btnClear = document.getElementById('btn-clear');
const tbody = document.getElementById('lista_cliente');
const btnSalvar = document.getElementById('btnSalvar');
const form = document.getElementById('form-cadastro');
const modalEl = document.getElementById('mdCadastroCliente');

function escapeHtml(s) { return (s + '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m])); }

async function removerUsuario(id) {
  if (confirm('Confirma a exclusão do usuário ID ' + id + '?')) {
    const formData = new FormData();
    formData.append('id', id);
    await fetch('controllerexcluir2.php', { method: 'POST', body: formData });
    fetchSearch();
  }
}

function render(rows) {
  tbody.innerHTML = '';
  if (!rows || rows.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6">Nenhum registro encontrado</td></tr>';
    return;
  }
  rows.forEach(r => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.id}</td>
        <td>${escapeHtml(r.nome_completo)}</td>
        <td>${escapeHtml(r.cpf ?? '')}</td>
        <td>${escapeHtml(r.email ?? '')}</td>
        <td>${escapeHtml(r.created_at ?? '')}</td>
        <td>
          <div class="btn-group">
            <button class="btn btn-outline-danger btn-sm" onclick="removerUsuario(${r.id})">Excluir</button>
          </div>
        </td>`;
    tbody.appendChild(tr);
  });
}

function fetchSearch() {
  const params = new URLSearchParams({ q: q.value, field: field.value });
  fetch('./search2.php?q=' + q + '&field=' + field)
    .then(r => r.json())
    .then(render)
    .catch(() => tbody.innerHTML = '<tr><td colspan="6">Erro na busca</td></tr>');
}

btnSearch.addEventListener('click', fetchSearch);
btnClear.addEventListener('click', () => { q.value = ''; field.value = 'nome'; fetchSearch(); });
q.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); fetchSearch(); } });

form.addEventListener('submit', async e => {
  e.preventDefault();
  const data = new FormData(form);
  btnSalvar.disabled = true; btnSalvar.textContent = 'Salvando...';
  try {
    const resp = await fetch('controllerusuario.php', { method: 'POST', body: data });
    const json = await resp.json();
    if (json.status) {
      (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).hide();
      form.reset(); fetchSearch(); alert(json.msg || 'Salvo com sucesso');
    } else alert(json.msg || 'Erro ao salvar');
  } catch (err) { alert('Erro ao enviar formulário'); }
  finally { btnSalvar.disabled = false; btnSalvar.textContent = 'Salvar'; }
});

fetchSearch();