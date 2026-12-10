// N'affiche que les parcours du département choisi
const dep = document.getElementById('dep');
const parcours = document.getElementById('parcours');
function filtrer() {
  for (const o of parcours.options) {
    if (!o.value) continue;
    const ok = o.dataset.dep === dep.value;
    o.hidden = o.disabled = !ok;
    if (!ok && o.selected) parcours.value = '';
  }
}
dep.addEventListener('change', filtrer);
filtrer();
