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
console.log(failures === 0 ? 'Tous les tests passent' : failures + ' échec(s)');
process.exit(failures === 0 ? 0 : 1);
