/**
 * The Normal Christian Life – self-assessment receiver
 *
 * Saves each submission from theabbeypawleysisland.com/the-normal-christian-life/self-assessment
 * to the "Normal Christian Life Self-Assessment – Responses" Google Sheet, then emails
 * the results to the person who took it and to The Abbey.
 *
 * Setup (one time): Extensions > Apps Script in the Responses sheet, paste this in,
 * Deploy > New deployment > Web app, Execute as: Me, Who has access: Anyone.
 * Copy the web app URL into the self-assessment page's endpoint setting.
 */

const SHEET_ID = '1tw4plZD2UhGr1p9yu1vUXD8yWvo8U3fHLx2u13Hi2wc';
const SHEET_NAME = 'Responses';
const ABBEY_EMAIL = 'percy@theabbeypawleysisland.com';   // who at The Abbey receives a copy
const PAGE_URL = 'https://www.theabbeypawleysisland.com/the-normal-christian-life';

const LINES = [
  ['Know that God is real', 'hear'],
  ['Experience His love', 'know'],
  ['Receive His forgiveness, and so forgive others', 'grow'],
  ['Hear His voice and enjoy time with Him', 'hear'],
  ['Behave like a son or daughter of God', 'know'],
  ['Have confidence in what God is calling you to do', 'know'],
  ['Worship Him for who He is', 'hear'],
  ['Know your gifts and how to use them in the Body', 'know'],
  ['Allow God to heal you in mind, body, and soul', 'grow'],
  ['Be empowered by the Holy Spirit', 'grow'],
  ['Participate in the good works He prepared for you', 'bless'],
  ['Expect His reign on earth as in heaven', 'bless'],
];
const MOVEMENTS = [
  ['hear', 'Hear God’s Voice'],
  ['know', 'Know Who We Are'],
  ['bless', 'Bless Others'],
  ['grow', 'Grow in Faith'],
];

function doPost(e) {
  const d = JSON.parse(e.postData.contents);
  // Trim, cap the length, and stop text starting with = + - @ from being read as a formula.
  const clean = (v, n) => String(v == null ? '' : v).trim().slice(0, n || 120).replace(/^[=+\-@]/, "'$&");
  const first = clean(d.first), last = clean(d.last), email = clean(d.email, 200);
  const scores = LINES.map((_, i) => {
    const n = Math.round(Number((d.scores || [])[i]));
    return n >= 1 && n <= 10 ? n : '';
  });
  if (!first || !last || scores.some(s => s === '')) return reply({ ok: false, error: 'incomplete' });

  // Averages per movement, and the highest and lowest.
  const avg = {};
  MOVEMENTS.forEach(([key]) => {
    const vals = scores.filter((_, i) => LINES[i][1] === key);
    avg[key] = vals.reduce((a, b) => a + b, 0) / vals.length;
  });
  const ranked = MOVEMENTS.slice().sort((a, b) => avg[b[0]] - avg[a[0]]);
  const strongest = ranked[0][1], growth = ranked[ranked.length - 1][1];

  let prev = null;   // this person's last result, found by email
  const lock = LockService.getScriptLock();
  lock.waitLock(20000);
  try {
    const sh = SpreadsheetApp.openById(SHEET_ID).getSheetByName(SHEET_NAME);
    prev = previousResult(sh, email);
    sh.appendRow([new Date(), first, last, email, '', '', '', '', strongest, growth].concat(scores));
    const row = sh.getLastRow();
    // Movement averages as formulas over that row's answers (columns K–V hold lines 1–12).
    sh.getRange(row, 5, 1, 4).setFormulasR1C1([[
      '=AVERAGE(RC11,RC14,RC17)',        // Hear: lines 1, 4, 7
      '=AVERAGE(RC12,RC15,RC16,RC18)',   // Know: lines 2, 5, 6, 8
      '=AVERAGE(RC21,RC22)',             // Bless: lines 11, 12
      '=AVERAGE(RC13,RC19,RC20)',        // Grow: lines 3, 9, 10
    ]]);
  } finally {
    lock.releaseLock();
  }

  const html = emailHtml(first, scores, avg, strongest, growth, prev);
  const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  if (validEmail) {
    MailApp.sendEmail({
      to: email, replyTo: ABBEY_EMAIL, name: 'The Abbey at Pawleys Island',
      subject: 'Your Normal Christian Life self-assessment', htmlBody: html,
    });
  }
  MailApp.sendEmail({
    to: ABBEY_EMAIL, replyTo: validEmail ? email : ABBEY_EMAIL, name: 'Abbey website',
    subject: 'Self-assessment: ' + first + ' ' + last,
    htmlBody: '<p style="font-family:Garamond,Georgia,serif">' + esc(first + ' ' + last) +
      (validEmail ? ' (' + esc(email) + ')' : ' (no email given)') + ' completed the self-assessment.</p>' + html,
  });
  return reply({ ok: true });
}

function emailHtml(first, scores, avg, strongest, growth, prev) {
  const font = 'font-family:\'EB Garamond\',Garamond,Georgia,serif;color:#00264d';
  const cell = 'padding:6px 16px 6px 0;' + font;
  const head = prev
    ? '<tr><td style="' + cell + '"></td><td style="' + cell + '">' + Utilities.formatDate(prev.date, 'America/New_York', 'MMM d, yyyy') +
      '</td><td style="' + cell + '">Now</td><td style="' + cell + '">Change</td></tr>'
    : '';
  const rows = head + MOVEMENTS.map(([key, name]) => {
    let r = '<tr><td style="' + cell + '">' + name + '</td>';
    if (prev) {
      const diff = avg[key] - prev.avg[key];
      r += '<td style="' + cell + '">' + prev.avg[key].toFixed(1) + '</td>';
      r += '<td style="' + cell + 'font-weight:bold">' + avg[key].toFixed(1) + '</td>';
      r += '<td style="' + cell + '">' + (Math.abs(diff) < 0.05 ? 'same' : (diff > 0 ? '+' : '−') + Math.abs(diff).toFixed(1)) + '</td>';
    } else {
      r += '<td style="' + cell + 'font-weight:bold">' + avg[key].toFixed(1) + '</td>';
    }
    return r + '</tr>';
  }).join('');
  const lines = LINES.map(([text], i) =>
    '<tr><td style="padding:3px 16px 3px 0;' + font + '">' + (i + 1) + '. ' + text + '</td>' +
    '<td style="padding:3px 0;' + font + '">' + scores[i] + '</td></tr>').join('');
  return '<div style="max-width:560px;' + font + ';font-size:16px;line-height:1.5">' +
    '<p>' + esc(first) + ', thank you for taking the Normal Christian Life self-assessment.</p>' +
    '<p><strong>Strongest right now:</strong> ' + strongest + '<br>' +
    '<strong>Where God may be inviting you to grow:</strong> ' + growth + '</p>' +
    '<h3 style="' + font + ';margin:20px 0 6px">Your four movements (average of 10)</h3>' +
    (prev ? '<p>Compared with the last time you took it:</p>' : '') + '<table>' + rows + '</table>' +
    '<h3 style="' + font + ';margin:20px 0 6px">Your answers</h3><table>' + lines + '</table>' +
    '<h3 style="' + font + ';margin:20px 0 6px">Reflect &amp; respond</h3><ol>' +
    '<li>What is God saying to you through this exercise?</li>' +
    '<li>What might He want you to do with what you’ve noticed?</li>' +
    '<li>Who can help you in this process?</li>' +
    '<li>What questions do you now have for God?</li></ol>' +
    '<p>Take your next step: bring these results to your small group or a member of the clergy, ' +
    'and talk through where you are highest and lowest.</p>' +
    '<p><a href="' + PAGE_URL + '" style="color:#3c5b3b">The Normal Christian Life</a> · The Abbey at Pawleys Island</p></div>';
}

// The most recent earlier submission with the same email (columns A–H: date … Grow average).
function previousResult(sh, email) {
  if (!email || sh.getLastRow() < 2) return null;
  const rows = sh.getRange(2, 1, sh.getLastRow() - 1, 8).getValues();
  for (let i = rows.length - 1; i >= 0; i--) {
    const r = rows[i];
    if (String(r[3]).trim().toLowerCase() === email.toLowerCase() && typeof r[4] === 'number') {
      return { date: new Date(r[0]), avg: { hear: r[4], know: r[5], bless: r[6], grow: r[7] } };
    }
  }
  return null;
}

function esc(s) {
  return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function reply(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}
