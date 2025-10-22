/* ====== CONFIG ====== */
const SHOP_WHATSAPP = "5511990000000"; // 55 + DDD + número (sem +)

/* ====== DADOS ====== */
const SERVICES = [
  { name: "Corte masculino",  price: 35, duration: 30 },
  { name: "Barba desenhada",  price: 25, duration: 25 },
  { name: "Corte + Barba",    price: 55, duration: 60 },
  { name: "Luzes",            price: 60, duration: 60 },
  { name: "Sobrancelha",      price: 10, duration: 15 },
  { name: "Hidratação capilar", price: 30, duration: 30 },
  { name: "Navalha premium",  price: 40, duration: 30 },
];

const BARBERS = ["Marcus Campos", "Daniel Ramos", "Eduardo Belucci"];

/* ====== HELPERS ====== */
const $ = (s, p=document) => p.querySelector(s);

function clearSelect(sel){ while(sel && sel.options.length) sel.remove(0); }
function populateSelect(sel, items, getLabel){
  if(!sel) return;
  clearSelect(sel);
  const opt0 = document.createElement('option');
  opt0.value=""; opt0.textContent="Selecione...";
  sel.appendChild(opt0);
  items.forEach(it=>{
    const o = document.createElement('option');
    o.value = getLabel ? getLabel(it) : it;
    o.textContent = getLabel ? getLabel(it) : it;
    sel.appendChild(o);
  });
  sel.disabled = false;
}

function serviceInfo(name){
  const it = SERVICES.find(s=>s.name===name);
  return it || {name, price:0, duration:0};
}

function priceFor(name){ return serviceInfo(name).price; }

function fmtDate(iso){ if(!iso) return ""; const [y,m,d]=iso.split("-"); return `${d}/${m}/${y}`; }

async function currentUser(){
  try{ const r = await fetch('api/user_me.php'); if(!r.ok) return null; return await r.json(); }catch(e){ return null; }
}

/* ====== DISPONIBILIDADE (HORÁRIOS) ====== */
async function fetchSlots({date, barber}){
  if(!date || !barber) return [];
  try{
    const url = `api/availability.php?date=${encodeURIComponent(date)}&barber=${encodeURIComponent(barber)}`;
    const r = await fetch(url);
    const j = await r.json();
    // aceita {slots:[...]} ou array direto
    if(Array.isArray(j)) return j;
    if(j && Array.isArray(j.slots)) return j.slots;
    return [];
  }catch(e){ return []; }
}

/* ====== RESUMO ====== */
function buildSummary(data){
  if(!data.service) return "Selecione um serviço, escolha data e hora…";
  const info = serviceInfo(data.service);
  let s = `<strong>${data.service}</strong>`;
  if(data.barber) s += ` · ${data.barber}`;
  if(data.date)   s += ` · ${fmtDate(data.date)}`;
  if(data.time)   s += ` · ${data.time}`;
  s += ` — R$ ${info.price} · ${info.duration}min`;
  return s;
}

function bindSummary(prefix){
  const serviceEl = $(`#${prefix==="qb"?"qbServico":"servico"}`);
  const barberEl  = $(`#${prefix==="qb"?"qbBarbeiro":"barbeiro"}`);
  const dateEl    = $(`#${prefix==="qb"?"qbData":"data"}`);
  const timeEl    = $(`#${prefix==="qb"?"qbHora":"hora"}`);
  const target    = $(`#${prefix==="qb"?"qbResumo":"resumo"}`);
  if(!serviceEl || !target) return;
  function update(){
    const data = {
      service: serviceEl.value,
      barber : barberEl?.value,
      date   : dateEl?.value,
      time   : timeEl?.value
    };
    target.innerHTML = buildSummary(data);
  }
  ["change","input"].forEach(evt=>{
    serviceEl?.addEventListener(evt, update);
    barberEl?.addEventListener(evt, update);
    dateEl?.addEventListener(evt, update);
    timeEl?.addEventListener(evt, update);
  });
  setTimeout(update, 0);
}

/* ====== FORMS ====== */
async function mountQuick(){
  const f = $("#quickBookingForm"); if(!f) return;

  // Garantir selects populados
  populateSelect($("#qbServico"),  SERVICES, s=>s.name);
  populateSelect($("#qbBarbeiro"), BARBERS);

  // Preencher nome/telefone se logado
  const me = await currentUser();
  if(me){
    $("#qbNome")?.setAttribute("value", me.name||"");
    $("#qbTel")?.setAttribute("value",  me.phone||"");
  }

  // Badge de preço + duração
  const qbPrecoEl = $("#qbPreco");
  const syncPrice = () => {
    const v = $("#qbServico").value;
    const info = serviceInfo(v);
    if(qbPrecoEl) qbPrecoEl.textContent = v ? `— R$ ${info.price} · ${info.duration}min` : "— R$ 0";
  };
  $("#qbServico").addEventListener("change", syncPrice);
  syncPrice();

  // Horários
  async function refreshTimes(){
    const date = $("#qbData").value;
    const barber = $("#qbBarbeiro").value;
    const sel = $("#qbHora");
    clearSelect(sel);
    const slots = await fetchSlots({date, barber});
    if(!slots.length){
      const o = document.createElement("option");
      o.value=""; o.textContent="Sem horários";
      sel.appendChild(o);
      return;
    }
    const o0 = document.createElement("option");
    o0.value=""; o0.textContent="Selecione...";
    sel.appendChild(o0);
    slots.forEach(t=>{
      const o = document.createElement("option"); o.value=t; o.textContent=t; sel.appendChild(o);
    });
  }
  $("#qbBarbeiro").addEventListener("change", refreshTimes);
  $("#qbData").addEventListener("change", refreshTimes);
  $("#qbHora").addEventListener("focus", ()=>{ if($("#qbHora").options.length<=1) refreshTimes(); });

  bindSummary("qb");
}

async function mountFull(){
  const f = $("#bookingForm"); if(!f) return;

  // Garantir selects populados
  populateSelect($("#servico"),  SERVICES, s=>s.name);
  populateSelect($("#barbeiro"), BARBERS);

  // Preencher nome/telefone se logado
  const me = await currentUser();
  if(me){
    $("#nome")?.setAttribute("value", me.name||"");
    $("#telefone")?.setAttribute("value",  me.phone||"");
  }

  // Badge de preço + duração
  const precoEl = $("#precoServico");
  const syncPrice = () => {
    const v = $("#servico").value;
    const info = serviceInfo(v);
    if(precoEl) precoEl.textContent = v ? `— R$ ${info.price} · ${info.duration}min` : "— R$ 0";
  };
  $("#servico").addEventListener("change", syncPrice);
  syncPrice();

  // Horários
  async function refreshTimes(){
    const date = $("#data").value;
    const barber = $("#barbeiro").value;
    const sel = $("#hora");
    clearSelect(sel);
    const slots = await fetchSlots({date, barber});
    if(!slots.length){
      const o = document.createElement("option");
      o.value=""; o.textContent="Sem horários";
      sel.appendChild(o);
      return;
    }
    const o0 = document.createElement("option");
    o0.value=""; o0.textContent="Selecione...";
    sel.appendChild(o0);
    slots.forEach(t=>{
      const o = document.createElement("option"); o.value=t; o.textContent=t; sel.appendChild(o);
    });
  }
  $("#barbeiro").addEventListener("change", refreshTimes);
  $("#data").addEventListener("change", refreshTimes);
  $("#hora").addEventListener("focus", ()=>{ if($("#hora").options.length<=1) refreshTimes(); });

  bindSummary();
}

/* ====== INIT ====== */
document.addEventListener("DOMContentLoaded", ()=>{
  // Nunca deixar selects travados
  ["qbServico","qbBarbeiro","servico","barbeiro"].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.disabled = false;
  });
  mountQuick();
  mountFull();
});
