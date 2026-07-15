function togglePassword(){const p=document.getElementById('password');const b=p.nextElementSibling;p.type=p.type==='password'?'text':'password';b.textContent=p.type==='password'?'Show':'Hide'}
function confirmDelete(){return confirm('Are you sure you want to delete this record? This action cannot be undone.')}function toggleFilters(){document.getElementById('filters')?.classList.toggle('show')}
document.querySelectorAll('[data-modal]').forEach(b=>b.addEventListener('click',()=>document.getElementById(b.dataset.modal)?.showModal()));
document.querySelectorAll('.close-dialog').forEach(b=>b.addEventListener('click',()=>b.closest('dialog')?.close()));
document.querySelectorAll('.delete-trigger').forEach(b=>b.addEventListener('click',()=>{const d=document.getElementById('delete-dialog');document.getElementById('delete-form').action=b.dataset.action;document.getElementById('delete-name').textContent=b.dataset.name;d.showModal()}));
document.querySelectorAll('[data-settings-tab]').forEach(b=>b.addEventListener('click',()=>{const tab=b.dataset.settingsTab;document.querySelectorAll('.settings-tabs button').forEach(x=>x.classList.toggle('active',x.dataset.settingsTab===tab));document.querySelectorAll('.settings-pane').forEach(x=>x.classList.toggle('active',x.dataset.pane===tab));}));
setTimeout(()=>document.querySelectorAll('.alert.success').forEach(a=>a.remove()),3500);
