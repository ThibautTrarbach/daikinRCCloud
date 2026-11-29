// Mémoire zone / onglet du widget dashboard (refreshWidget() redessine le widget à chaque message MQTT).
// Lancer depuis la racine du dépôt : node tests/widget_state_test.js
const fs = require('fs');
const path = require('path');

const tpl = fs.readFileSync(path.join(__dirname, '../core/template/dashboard/daikinRCCloud.html'), 'utf8');
const names = ['DRCrestoreZone', 'DRCrestoreMenu', 'DRCremember'];
const sources = names.map((n) => {
	const m = tpl.match(new RegExp('function ' + n + '\\([\\s\\S]*?\\n\\}'));
	return m ? m[0] : '';
});
let failures = 0;
function check(label, ok) {
	console.log((ok ? 'OK   ' : 'FAIL ') + label);
	if (!ok) failures++;
}
check('fonctions présentes dans le template', sources.every(Boolean));
if (sources.every(Boolean)) {
	const window = {};
	const api = new Function('window', 'window.DRCstate = window.DRCstate || {};\n' + sources.join('\n') + '\nreturn {' + names.join(', ') + '};')(window);
	const zones = {default: {}, Tank: {}};
	const allShown = () => true;

	check('sans mémoire : zone par défaut', api.DRCrestoreZone('12', 'default', zones) === 'default');
	check('sans mémoire : onglet 1', String(api.DRCrestoreMenu('12', allShown)) === '1');

	api.DRCremember('12', 'zone', 'Tank');
	api.DRCremember('12', 'menu', '3');
	check('zone choisie conservée après redessin', api.DRCrestoreZone('12', 'default', zones) === 'Tank');
	check('onglet choisi conservé après redessin', String(api.DRCrestoreMenu('12', allShown)) === '3');
	check('onglet masqué dans la zone (ballon) : retour à 1', String(api.DRCrestoreMenu('12', (m) => String(m) !== '3')) === '1');
	check('zone disparue : retour à la zone par défaut', api.DRCrestoreZone('12', 'default', {default: {}}) === 'default');
	check('mémoire propre à chaque équipement', api.DRCrestoreZone('13', 'default', zones) === 'default');
}
// Clics +/- rapprochés : affichage immédiat, une seule commande avec la valeur finale
const bumpNames = ['DRCdelaySend', 'DRCbumpTemp'];
const bumpSrc = bumpNames.map((n) => (tpl.match(new RegExp('function ' + n + '\\([\\s\\S]*?\\n\\}')) || [''])[0]);
check('fonctions consigne présentes dans le template', bumpSrc.every(Boolean));
if (bumpSrc.every(Boolean)) {
	let shown = '24';
	const sent = [];
	const timers = {};
	let nextId = 1;
	const fake$ = () => ({ attr: () => shown });
	const env = {
		window: {},
		$: fake$,
		DRCshowTemp: (_eq, v) => { shown = String(v); },
		DRCexecCmd: (id, opts) => sent.push([id, opts.slider]),
		setTimeout: (fn) => { const id = nextId++; timers[id] = fn; return id; },
		clearTimeout: (id) => { delete timers[id]; },
	};
	const bump = new Function(...Object.keys(env), bumpSrc.join('\n') + '\nreturn DRCbumpTemp;')(...Object.values(env));
	for (let i = 0; i < 4; i++) bump('12', '99', 0.5);
	check('4 clics + : consigne affichée tout de suite à 26', shown === '26');
	check('4 clics + : aucune commande avant la pause', sent.length === 0);
	Object.values(timers).forEach((fn) => fn());
	check('4 clics + : une seule commande, valeur finale 26', sent.length === 1 && sent[0][0] === '99' && sent[0][1] === 26);
}
console.log(failures === 0 ? 'Tous les tests passent' : failures + ' échec(s)');
process.exit(failures === 0 ? 0 : 1);
