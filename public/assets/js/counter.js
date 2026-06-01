
(function () {
'use strict';

function parseCounterText(text) {
  // Ex: "15,000+" -> { target: 15000, suffix: "+" }
  // Ex: "98%"     -> { target: 98, suffix: "%" }
  // Ex: "50"      -> { target: 50, suffix: "" }
  var trimmed = (text || '').trim();
  var match = trimmed.match(/^([0-9][0-9\s,\.]*)(.*)$/);
  if (!match) return { target: 0, suffix: '' };

  var numberPart = match[1].replace(/\s/g, '').replace(/,/g, '');
  // Si jamais il y a des points en séparateur de milliers, on les enlève.
  // (On garde les décimales seulement si elles existent vraiment.)
  if (numberPart.indexOf('.') > -1 && numberPart.split('.').length > 2) {
    numberPart = numberPart.replace(/\./g, '');
  }

  var target = parseFloat(numberPart);
  if (isNaN(target)) target = 0;

  var suffix = (match[2] || '').trim();
  return { target: target, suffix: suffix };
}

function formatNumber(n) {
  // Format local (fr-FR pour l'affichage): 15000 -> "15 000"
  try {
    return Math.round(n).toLocaleString('fr-FR');
  } catch (e) {
    return String(Math.round(n));
  }
}

function animateCounter(el) {
  if (!el || el.__rxAnimated) return;
  el.__rxAnimated = true;

  var original = el.textContent;
  var parsed = parseCounterText(original);
  var target = parsed.target;
  var suffix = parsed.suffix;

  var duration = 1200; // ms
  var startTime = null;

  // start at 0
  el.textContent = '0' + suffix;

  function step(timestamp) {
    if (!startTime) startTime = timestamp;
    var progress = Math.min((timestamp - startTime) / duration, 1);

    // easing out (smooth)
    var eased = 1 - Math.pow(1 - progress, 3);
    var current = target * eased;

    el.textContent = formatNumber(current) + suffix;

    if (progress < 1) {
      window.requestAnimationFrame(step);
    } else {
      // ensure exact final
      el.textContent = formatNumber(target) + suffix;
    }
  }

  window.requestAnimationFrame(step);
}

function initCounters() {
  var section = document.querySelector('.counter-section');
  if (!section) return;

  var counters = section.querySelectorAll('[data-counter]');
  if (!counters.length) return;

  // Fallback si IntersectionObserver n'existe pas
  if (!('IntersectionObserver' in window)) {
    counters.forEach(function (el) { animateCounter(el); });
    return;
  }

  var observer = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        counters.forEach(function (el) { animateCounter(el); });
        obs.disconnect();
      }
    });
  }, { threshold: 0.35 });

  observer.observe(section);
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initCounters);
} else {
  initCounters();
}
})();