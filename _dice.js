/* _dice.js — shared dice roller logic */
const DICE_COLORS = {
    4:   { fill: '#2a9d2a', stroke: '#1a6d1a' },
    6:   { fill: '#1a7ac7', stroke: '#0d5090' },
    8:   { fill: '#7a40b0', stroke: '#502a80' },
    10:  { fill: '#c44f00', stroke: '#8a3800' },
    12:  { fill: '#b03060', stroke: '#7a1a40' },
    20:  { fill: '#1b9090', stroke: '#0d5858' },
    100: { fill: '#555',    stroke: '#333'    },
};
let dice = [];
let lastSides = 20;
let nextId = 0;

function rollD(sides) { return Math.floor(Math.random() * sides) + 1; }
function addDie(sides) { lastSides = sides; dice.push({ id: nextId++, sides, value: rollD(sides) }); renderDice(); }
function addDieOfLast() { addDie(lastSides); }
function rollAll() { if(!dice.length) return; dice.forEach(d => d.value = rollD(d.sides)); renderDice(true); }
function clearDice() { dice = []; renderDice(); }
function removeDie(id) { dice = dice.filter(d => d.id !== id); renderDice(); }
function rollSingle(id) { const d = dice.find(x => x.id === id); if(d){ d.value = rollD(d.sides); renderDice(false, id); } }

function buildDieSVG(sides, value, id) {
    const c = DICE_COLORS[sides] || { fill: '#888', stroke: '#555' };
    let shape = '';
    if      (sides === 4)                  shape = `<polygon points="36,6 70,66 2,66" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else if (sides === 6)                  shape = `<rect x="4" y="8" width="64" height="56" rx="6" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else if (sides === 8)                  shape = `<polygon points="36,4 68,36 36,68 4,36" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else if (sides === 10 || sides === 100)shape = `<polygon points="36,4 68,30 56,68 16,68 4,30" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else if (sides === 12)                 shape = `<polygon points="36,4 68,26 58,62 14,62 4,26" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else if (sides === 20)                 shape = `<polygon points="36,4 64,18 68,50 50,68 22,68 4,50 8,18" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    else shape = `<circle cx="36" cy="36" r="32" fill="${c.fill}" stroke="${c.stroke}" stroke-width="2"/>`;
    return `<svg class="die-svg" data-id="${id}" width="72" height="72" viewBox="0 0 72 72" onclick="rollSingle(${id})" title="Click to reroll">${shape}<text x="36" y="42" text-anchor="middle" fill="white" font-family="Cinzel,serif" font-size="20" font-weight="700">${value}</text></svg>`;
}

function renderDice(animateAll = false, animateId = null) {
    const stage = document.getElementById('diceStage');
    if (!stage) return;
    if (!dice.length) {
        stage.innerHTML = `<span style="color:var(--text-dim);font-style:italic;font-size:0.9rem;">Select a die below to begin rolling...</span><div class="dice-total-box" id="totalBox" style="display:none">Total <span>0</span></div>`;
        return;
    }
    let html = dice.map(d => `<div class="dice-display"><div class="die-label">d${d.sides===100?'%':d.sides}</div>${buildDieSVG(d.sides,d.value,d.id)}<button onclick="removeDie(${d.id})" style="background:none;border:none;color:#555;font-size:0.7rem;cursor:pointer;padding:0;margin-top:2px;" title="Remove">✕</button></div>`).join('');
    const total = dice.reduce((s,d) => s+d.value, 0);
    html += `<div class="dice-total-box" id="totalBox">Total <span id="totalVal">${total}</span></div>`;
    stage.innerHTML = html;
    if (animateAll) {
        stage.querySelectorAll('.die-svg').forEach(el => { el.classList.remove('rolling'); void el.offsetWidth; el.classList.add('rolling'); el.addEventListener('animationend',()=>el.classList.remove('rolling'),{once:true}); });
    } else if (animateId !== null) {
        const el = stage.querySelector(`[data-id="${animateId}"]`);
        if(el){ el.classList.remove('rolling'); void el.offsetWidth; el.classList.add('rolling'); el.addEventListener('animationend',()=>el.classList.remove('rolling'),{once:true}); }
    }
}
