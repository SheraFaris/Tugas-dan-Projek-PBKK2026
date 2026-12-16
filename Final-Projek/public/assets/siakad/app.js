document.querySelectorAll('form[data-confirm]').forEach(form=>form.addEventListener('submit',e=>{if(!confirm(form.dataset.confirm))e.preventDefault()}));
document.querySelectorAll('.filter').forEach(input=>input.addEventListener('input',()=>{const q=input.value.toLowerCase();input.closest('.panel').querySelectorAll('tbody tr').forEach(tr=>{tr.hidden=!tr.textContent.toLowerCase().includes(q)})}));
const select=document.getElementById('account-role');
if(select){const update=()=>{for(const [role,id] of [['mahasiswa','student-field'],['dosen','lecturer-field']]){const f=document.getElementById(id);f.hidden=select.value!==role;f.querySelector('select').required=!f.hidden;}};select.addEventListener('change',update);update();}
