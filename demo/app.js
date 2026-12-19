const key = 'osmaick-stock-demo-v1';
const initial = [
  ['TEC-001','Teclado inalámbrico',24,8,38.50],['TEC-002','Mouse ergonómico',6,8,24.90],
  ['TEC-003','Monitor 24 pulgadas',12,4,185],['ACC-001','Soporte de aluminio',3,5,29],
  ['ACC-002','Cable USB-C',48,12,9.50],['TEC-004','Auriculares estéreo',16,5,52]
];
function seed() {
  const products = initial.map(([sku,name,quantity,level,price],i) => ({id:i+1,sku,name,quantity,level,price}));
  return {products,movements:products.map(p => ({product:p.name,type:'in',quantity:p.quantity,note:'Inventario inicial',date:new Date().toISOString()}))};
}
let state;
try { state = JSON.parse(localStorage.getItem(key)) || seed(); } catch { state = seed(); }
let editing = null;
const $ = s => document.querySelector(s);
const productForm = $('#product'), movementForm = $('#movement');
const money = n => 'US$ ' + Number(n).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
function save() { try { localStorage.setItem(key,JSON.stringify(state)); } catch { notify('El navegador no permite guardar cambios de forma permanente.'); } }
function notify(message) { const n=$('#notice'); n.textContent=message; n.hidden=false; n.className='notice success'; }
function cell(row,value,cls='') { const td=document.createElement('td'); td.textContent=value; td.className=cls; row.append(td); return td; }
function render() {
  const ps=state.products, q=$('#q').value.trim().toLowerCase();
  $('#count').textContent=ps.length;
  $('#units').textContent=ps.reduce((s,p)=>s+p.quantity,0);
  $('#low').textContent=ps.filter(p=>p.quantity<=p.level).length;
  $('#value').textContent=money(ps.reduce((s,p)=>s+p.quantity*p.price,0));
  const body=$('#products'); body.replaceChildren();
  for (const p of ps.filter(p=>(p.name+' '+p.sku).toLowerCase().includes(q)).sort((a,b)=>a.name.localeCompare(b.name))) {
    const tr=document.createElement('tr'); cell(tr,p.name,'name'); cell(tr,p.sku); cell(tr,p.quantity); cell(tr,money(p.price));
    const status=cell(tr,''); const badge=document.createElement('span'); badge.className='pill '+(p.quantity<=p.level?'low':'good'); badge.textContent=p.quantity<=p.level?'Stock bajo':'Disponible'; status.append(badge);
    const button=document.createElement('button'); button.type='button'; button.textContent='Editar'; button.addEventListener('click',()=>edit(p)); cell(tr,'').append(button); body.append(tr);
  }
  if (!body.children.length) { const tr=document.createElement('tr'); cell(tr,'No hay productos.').colSpan=6; body.append(tr); }
  const select=movementForm.elements.product, current=select.value;
  select.replaceChildren(new Option('Selecciona un producto',''));
  for (const p of ps) select.add(new Option(p.name+' · '+p.quantity+' uds.',p.id));
  select.value=current;
  const moves=$('#movements'); moves.replaceChildren();
  for (const m of [...state.movements].reverse().slice(0,8)) {
    const tr=document.createElement('tr'); cell(tr,m.product,'name'); cell(tr,m.type==='in'?'Entrada':'Salida'); cell(tr,m.quantity);
    cell(tr,new Date(m.date).toLocaleString('es')); cell(tr,m.note||'—'); moves.append(tr);
  }
}
function clearForm() { editing=null; productForm.reset(); $('#form-title').textContent='Nuevo producto'; $('#save').textContent='Crear producto'; $('#initial').hidden=false; productForm.elements.quantity.disabled=false; $('#cancel').hidden=true; }
function edit(p) {
  editing=p.id;
  for (const k of ['name','sku','price','level']) productForm.elements[k].value=p[k];
  $('#form-title').textContent='Editar producto'; $('#save').textContent='Guardar cambios';
  $('#initial').hidden=true; productForm.elements.quantity.disabled=true; $('#cancel').hidden=false;
  $('#product-form').scrollIntoView({behavior:'smooth'});
}
$('#cancel').addEventListener('click',clearForm);
$('#search').addEventListener('submit',e=>{e.preventDefault();render();});
productForm.addEventListener('submit',e=>{
  e.preventDefault(); const f=productForm.elements;
  const data={name:f.name.value.trim(),sku:f.sku.value.trim(),price:Number(f.price.value),level:Number(f.level.value)};
  if (!data.name||!data.sku) return notify('Completa el nombre y el SKU.');
  if (state.products.some(p=>p.sku.toLowerCase()===data.sku.toLowerCase() && p.id!==editing)) return notify('El SKU ya existe.');
  if (editing) Object.assign(state.products.find(p=>p.id===editing),data);
  else {
    const p={...data,id:Math.max(0,...state.products.map(p=>p.id))+1,quantity:Number(f.quantity.value)};
    state.products.push(p);
    if(p.quantity) state.movements.push({product:p.name,type:'in',quantity:p.quantity,note:'Inventario inicial',date:new Date().toISOString()});
  }
  save();clearForm();render();notify('Producto guardado.');
});
movementForm.addEventListener('submit',e=>{
  e.preventDefault(); const f=movementForm.elements, p=state.products.find(p=>p.id===Number(f.product.value)), qty=Number(f.quantity.value);
  if(!p || !Number.isInteger(qty) || qty<1) return notify('Selecciona un producto y una cantidad válida.');
  if(f.type.value==='out' && qty>p.quantity) return notify('La salida supera las unidades disponibles.');
  p.quantity+=f.type.value==='in'?qty:-qty;
  state.movements.push({product:p.name,type:f.type.value,quantity:qty,note:f.note.value,date:new Date().toISOString()});
  save();movementForm.reset();render();notify('Movimiento registrado.');
});
render();
