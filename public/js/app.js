function togglePassword(){const p=document.getElementById('password');const b=p.nextElementSibling;p.type=p.type==='password'?'text':'password';b.textContent=p.type==='password'?'Show':'Hide'}
function confirmDelete(){return confirm('Are you sure you want to delete this record? This action cannot be undone.')}
function toggleFilters(){document.getElementById('filters')?.classList.toggle('show')}
function filterBySupplier(supplierSelect, targetId){
    const supplierId = supplierSelect.value;
    const target = document.getElementById(targetId);
    const placeholder = target.querySelector('option[value=""]');
    let hasMatch = false;
    target.querySelectorAll('option[data-supplier]').forEach(opt => {
        const match = opt.dataset.supplier === supplierId;
        opt.hidden = !match;
        opt.disabled = !match;
        if (match) hasMatch = true;
    });
    target.value = '';
    target.disabled = !supplierId;
    placeholder.textContent = !supplierId ? 'Choose supplier first' : (hasMatch ? 'Choose product' : 'No products for this supplier');
}
document.addEventListener('click',(e)=>{const panel=document.getElementById('filters');if(!panel||!panel.classList.contains('show'))return;const wrap=panel.closest('.filter-panel-wrap');if(!wrap.contains(e.target))panel.classList.remove('show')});
document.querySelectorAll('[data-modal]').forEach(b=>b.addEventListener('click',()=>document.getElementById(b.dataset.modal)?.showModal()));
document.querySelectorAll('.close-dialog').forEach(b=>b.addEventListener('click',()=>{const dialog=b.closest('dialog');const form=dialog?.querySelector('form');form?.reset();dialog?.querySelectorAll('select[id$="-product"], select[id$="-stock"]').forEach(sel=>{sel.disabled=true;sel.querySelectorAll('option[data-supplier]').forEach(o=>{o.hidden=true;o.disabled=true});const ph=sel.querySelector('option[value=""]');if(ph)ph.textContent='Choose supplier first'});dialog?.close()}));
document.querySelectorAll('.delete-trigger').forEach(b=>b.addEventListener('click',()=>{const d=document.getElementById('delete-dialog');document.getElementById('delete-form').action=b.dataset.action;document.getElementById('delete-name').textContent=b.dataset.name;d.showModal()}));
document.querySelectorAll('[data-settings-tab]').forEach(b=>b.addEventListener('click',()=>{const tab=b.dataset.settingsTab;document.querySelectorAll('.settings-tabs button').forEach(x=>x.classList.toggle('active',x.dataset.settingsTab===tab));document.querySelectorAll('.settings-pane').forEach(x=>x.classList.toggle('active',x.dataset.pane===tab));}));
setTimeout(()=>document.querySelectorAll('.alert.success').forEach(a=>a.remove()),3500);
