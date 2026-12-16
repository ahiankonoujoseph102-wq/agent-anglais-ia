import { test } from 'node:test';
import assert from 'node:assert/strict';
import { BargeIn } from '../../public/js/barge-in.js';

// Simule `ms` millisecondes par pas de 20 : niveau du micro et de la voix.
function run(b, from, ms, mic, voice) {
    let fired = null;
    for (let t = from; t < from + ms; t += 20) {
        if (b.update(t, typeof mic === 'function' ? mic(t) : mic, voice) && fired === null) {
            fired = t;
        }
    }
    return fired;
}

test("l'écho du professeur, même fort, n'interrompt jamais", () => {
    const b = new BargeIn();
    // Écho : 30 % de la voix (micro sans bonne annulation d'écho), voix forte.
    assert.equal(run(b, 0, 10000, 0.15 * 0.3 * 2, 0.3), null);
});

test("l'élève qui parle par-dessus le professeur l'interrompt après un court instant", () => {
    const b = new BargeIn();
    run(b, 0, 3000, 0.01, 0.2); // le professeur parle, écho faible
    const fired = run(b, 3000, 2000, 0.12, 0.2); // l'élève parle fort
    assert.ok(fired !== null);
    assert.ok(fired - 3000 >= 440 && fired - 3000 <= 520);
});

test('rien dans les premiers instants de la réponse', () => {
    const b = new BargeIn();
    assert.equal(run(b, 0, 600, 0.2, 0.2), null);
});

test('un bruit bref (toux, porte) ne coupe pas le professeur', () => {
    const b = new BargeIn();
    run(b, 0, 2000, 0.01, 0.2);
    assert.equal(run(b, 2000, 200, 0.3, 0.2), null);
    assert.equal(run(b, 2200, 2000, 0.01, 0.2), null);
});

test('deux fausses alertes : plus d\'interruption automatique dans la séance', () => {
    const b = new BargeIn();
    run(b, 0, 2000, 0.01, 0.2);
    assert.ok(run(b, 2000, 1000, 0.15, 0.2) !== null);
    b.idle();
    run(b, 6000, 3000, 0.01, 0.2); // pas de parole de l'élève : fausse alerte
    assert.ok(run(b, 9000, 1000, 0.15, 0.2) !== null);
    b.idle();
    run(b, 13000, 3000, 0.01, 0.2);
    assert.equal(b.disabled, true);
    assert.equal(run(b, 16000, 2000, 0.3, 0.2), null);
});

test("une interruption suivie de la parole de l'élève est juste", () => {
    const b = new BargeIn();
    run(b, 0, 2000, 0.01, 0.2);
    const fired = run(b, 2000, 1000, 0.15, 0.2);
    b.learnerSpoke(fired + 300);
    b.idle();
    run(b, 6000, 3000, 0.01, 0.2);
    assert.equal(b.falseCount, 0);
    assert.equal(b.disabled, false);
});
