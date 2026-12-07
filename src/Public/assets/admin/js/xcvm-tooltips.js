/**
 * XC_VM — Sistema de Tooltips Auto-Explicativos (pt-BR)
 * ------------------------------------------------------
 * Motor genérico de tooltips para o painel administrativo e de revenda.
 *
 * Fontes de explicação (em ordem de prioridade):
 *   1. window.XC_TIPS.keys  — mapa chaveDeTraducao -> explicação (injetado
 *      pelos menus via atributo data-xc-tip="chave").
 *   2. window.XC_TIPS.labels — mapa textoRenderizado -> explicação (fallback
 *      para botões, cabeçalhos de tabela e controles comuns, casando o texto
 *      exibido com o texto exato do idioma ativo).
 *   3. Atributo title já presente no elemento (só re-estiliza).
 *
 * Funciona com conteúdo dinâmico (MutationObserver) e em toque (mobile).
 */
(function () {
  'use strict';

  var TIPS = window.XC_TIPS || { keys: {}, labels: {} };

  var HOST_ID = 'xc-tip-host';
  var SHOW_DELAY = 350;   // ms antes de abrir (hover)
  var HIDE_DELAY = 120;   // ms antes de fechar
  var MAX_W = 340;

  var host = null;
  var bubble = null;
  var arrow = null;
  var activeTarget = null;
  var showTimer = null, hideTimer = null;

  function ensureHost() {
    if (host && document.body.contains(host)) return;
    host = document.createElement('div');
    host.id = HOST_ID;
    host.setAttribute('aria-live', 'polite');
    host.innerHTML =
      '<div class="xc-tip" role="tooltip" style="display:none;position:absolute;z-index:10850;' +
      'max-width:' + MAX_W + 'px;background:#1e2233;color:#e7e9f2;border:1px solid #3a405c;' +
      'border-radius:8px;padding:8px 12px;font-size:13px;line-height:1.45;' +
      'box-shadow:0 8px 24px rgba(0,0,0,.35);pointer-events:none;opacity:0;' +
      'transition:opacity .12s ease;font-family:inherit;">' +
      '<span class="xc-tip-text"></span>' +
      '<i class="xc-tip-arrow" style="position:absolute;width:10px;height:10px;' +
      'background:#1e2233;border-left:1px solid #3a405c;border-top:1px solid #3a405c;' +
      'transform:rotate(45deg);transition:none;"></i>' +
      '</div>';
    document.body.appendChild(host);
    bubble = host.querySelector('.xc-tip');
    arrow = host.querySelector('.xc-tip-arrow');
  }

  function tipFor(el) {
    // 1) chave explícita via data-xc-tip
    var key = el.getAttribute && el.getAttribute('data-xc-tip');
    if (key && TIPS.keys[key]) return TIPS.keys[key];
    // 2) texto exibido casado com o dicionário de rótulos
    var text = (el.textContent || '').replace(/\s+/g, ' ').trim();
    if (text && TIPS.labels[text]) return TIPS.labels[text];
    return null;
  }

  function place(bx, by) {
    if (!bubble || !activeTarget) return;
    var r = activeTarget.getBoundingClientRect();
    var scrollX = window.scrollX || 0, scrollY = window.scrollY || 0;
    var top = r.bottom + scrollY + 8;
    var left = r.left + scrollX;
    var bw = bubble.offsetWidth, bh = bubble.offsetHeight;
    var vw = document.documentElement.clientWidth;
    if (left + bw > vw + scrollX - 8) left = Math.max(scrollX + 8, vw + scrollX - bw - 8);
    if (left < scrollX + 8) left = scrollX + 8;
    var spaceBelow = window.innerHeight - r.bottom;
    var spaceAbove = r.top;
    var ax = 'bottom';
    if (spaceBelow < bh + 14 && spaceAbove > spaceBelow) {
      top = r.top + scrollY - bh - 8;
      ax = 'top';
    }
    bubble.style.top = Math.round(top) + 'px';
    bubble.style.left = Math.round(left) + 'px';
    // seta apontando para o elemento
    var targetCenterX = r.left + r.width / 2 + scrollX;
    var arrowX = Math.min(Math.max(targetCenterX - left - 5, 10), bw - 20);
    arrow.style.left = arrowX + 'px';
    arrow.style.top = (ax === 'bottom') ? '-5.5px' : '';
    arrow.style.bottom = (ax === 'top') ? '-5.5px' : '';
    if (ax === 'bottom') {
      arrow.style.transform = 'rotate(45deg)';
      arrow.style.borderLeft = '1px solid #3a405c';
      arrow.style.borderTop = '1px solid #3a405c';
      arrow.style.borderRight = 'none';
      arrow.style.borderBottom = 'none';
    } else {
      arrow.style.transform = 'rotate(225deg)';
      arrow.style.borderRight = '1px solid #3a405c';
      arrow.style.borderBottom = '1px solid #3a405c';
      arrow.style.borderLeft = 'none';
      arrow.style.borderTop = 'none';
    }
  }

  function show(el) {
    ensureHost();
    var text = tipFor(el);
    if (!text) return;
    activeTarget = el;
    bubble.querySelector('.xc-tip-text').textContent = text;
    bubble.style.display = 'block';
    bubble.style.opacity = '0';
    bubble.style.left = '-9999px'; // medir fora da tela
    requestAnimationFrame(function () {
      if (!activeTarget) return;
      place();
      bubble.style.opacity = '1';
      el.setAttribute('data-xc-tip-active', '1');
      el.setAttribute('aria-describedby', HOST_ID);
    });
  }

  function hide(el) {
    if (activeTarget && el === activeTarget) {
      activeTarget.removeAttribute('data-xc-tip-active');
      if (el.hasAttribute('aria-describedby')) el.removeAttribute('aria-describedby');
      activeTarget = null;
      if (bubble) bubble.style.opacity = '0';
      if (bubble) setTimeout(function () { if (!activeTarget && bubble) bubble.style.display = 'none'; }, 120);
    }
  }

  function bindEvents() {
    document.addEventListener('mouseover', function (e) {
      var el = e.target && e.target.closest ? e.target.closest('[data-xc-tip],[title]') : null;
      if (!el || el === activeTarget) return;
      if (!el.hasAttribute('data-xc-tip') && !el.getAttribute('title')) return;
      clearTimeout(showTimer); clearTimeout(hideTimer);
      showTimer = setTimeout(function () { show(el); }, SHOW_DELAY);
    });
    document.addEventListener('mouseout', function (e) {
      var el = e.target && e.target.closest ? e.target.closest('[data-xc-tip],[title]') : null;
      if (!el) return;
      clearTimeout(showTimer);
      hideTimer = setTimeout(function () { hide(el); }, HIDE_DELAY);
    });
    document.addEventListener('focusin', function (e) {
      var el = e.target && e.target.closest ? e.target.closest('[data-xc-tip],[title]') : null;
      if (el) { clearTimeout(hideTimer); show(el); }
    });
    document.addEventListener('focusout', function (e) {
      var el = e.target && e.target.closest ? e.target.closest('[data-xc-tip],[title]') : null;
      if (el) hide(el);
    });
    // toque: primeiro toque mostra, toque fora fecha
    document.addEventListener('touchstart', function (e) {
      var el = e.target && e.target.closest ? e.target.closest('[data-xc-tip]') : null;
      if (el && el !== activeTarget) { e.preventDefault(); show(el); }
      else if (!el) { hide(activeTarget); }
    }, { passive: false });
    window.addEventListener('scroll', function () { if (activeTarget) place(); }, true);
    window.addEventListener('resize', function () { if (activeTarget) place(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') hide(activeTarget);
    });
  }

  // Suprimir o tooltip nativo do navegador para elementos que usam o nosso
  // sistema (o texto nativo já foi migrado para data-xc-tip-original).
  // Elementos gerenciados pelo Bootstrap (data-bs-toggle="tooltip") ficam intactos.
  function suppressNativeTitles(root) {
    var els = (root || document).querySelectorAll('[title]:not([data-xc-tip-native])');
    els.forEach(function (el) {
      el.setAttribute('data-xc-tip-native', '1');
      if (el.getAttribute('data-bs-toggle') === 'tooltip') {
        return; // tooltip próprio do Bootstrap — não interferir
      }
      el.setAttribute('data-xc-tip-original', el.getAttribute('title'));
      el.removeAttribute('title');
      el.setAttribute('data-xc-tip', el.getAttribute('data-xc-tip-original'));
    });
  }

  function scan(root) {
    suppressNativeTitles(root);
  }

  function init() {
    bindEvents();
    scan(document);
    var mo = new MutationObserver(function (mutations) {
      for (var i = 0; i < mutations.length; i++) {
        var m = mutations[i];
        for (var j = 0; j < m.addedNodes.length; j++) {
          var n = m.addedNodes[j];
          if (n.nodeType === 1) scan(n);
        }
      }
    });
    mo.observe(document.documentElement, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
