"""Draws the default thumbnails in resources/svg/thumbs. An uploaded image replaces them. Run: python3 scripts/thumbs.py
Colours come from CSS variables, so one drawing works in every tone (see .tone-* in app.css)."""
import math, os
OUT = os.path.join(os.path.dirname(__file__), '../resources/svg/thumbs')
A, B, C, D = 'var(--t-a)', 'var(--t-b)', 'var(--t-c)', 'var(--t-d)'   # main shape, second shape, accent, detail on main
def r(x, y, w, h, f, rx=8, e=''): return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{rx}" fill="{f}" {e}/>'
def c(x, y, q, f, e=''): return f'<circle cx="{x}" cy="{y}" r="{q}" fill="{f}" {e}/>'
def p(d, f='none', s='none', w=0, e=''): return f'<path d="{d}" fill="{f}" stroke="{s}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {e}/>'
def t(x, y, s, f, z=26, e=''): return f'<text x="{x}" y="{y}" fill="{f}" font-size="{z}" font-weight="700" style="font-family:var(--font-code)" xml:space="preserve" {e}>{s}</text>'
def g(tr, *k): return f'<g transform="{tr}">{"".join(k)}</g>'
PLANE = 'M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.500V19l-2 1.500V22l3.500-1 3.500 1v-1.500L13 19v-5.500z'
def plane(x, y, k, f, rot=90): return g(f'translate({x} {y}) rotate({rot}) scale({k}) translate(-11.500 -12)', p(PLANE, f))
def ticket(x, y, w, h, f, cut=.7, hole='var(--t-bg)'):
    k = x + w * cut
    return r(x, y, w, h, f, 16) + c(k, y, 13, hole) + c(k, y + h, 13, hole) + p(f'M{k} {y+26}V{y+h-22}', s=hole, w=4, e='stroke-dasharray="2 12"')
def terminal(rows, head):
    o = r(120, 58, 520, 330, A, 18) + p('M120 104H640', s=D, w=3) + ''.join(c(148 + i * 24, 81, 7, [C, B, D][i]) for i in range(3)) + t(226, 89, head, D, 20)
    for i, (s, on) in enumerate(rows): o += t(148, 152 + i * 44, s, C if on else D, 27)
    return o + r(148, 134 + len(rows) * 44, 16, 26, C, 2)
S = {}
S['sabre'] = terminal([('&gt; 115JANDACDXB', 1), ('1 XX 585 Y9 B9 M4', 0), ('2 XX 147 Y7 B4 K0', 0), ('&gt; 01Y1', 1)], 'SABRE PRACTICE')
S['amadeus'] = terminal([('&gt; AN15JANDACSIN', 1), ('1 XX 448 C4 Y9 B9', 0), ('2 XX 091 C2 Y6 H1', 0), ('&gt; SS1Y1', 1)], 'AMADEUS PRACTICE')
S['galileo'] = terminal([('&gt; A15JANDACLHR', 1), ('1 XX 202 J4 Y9 B7', 0), ('2 XX 006 J1 Y5 M2', 0), ('&gt; N1Y1', 1)], 'GALILEO PRACTICE')
S['gds'] = r(58, 92, 250, 176, B, 14) + r(196, 54, 280, 196, D, 14) + r(330, 112, 330, 230, A, 16) + t(80, 128, '&gt; 1', A, 22) + t(222, 92, '&gt; AN', A, 22) + t(358, 164, '&gt; A15JAN', C, 28) + ''.join(r(358, 192 + i * 34, w, 14, D, 7) for i, w in enumerate((210, 160, 190)))
S['ticket'] = g('rotate(-7 320 180)', ticket(80, 84, 490, 204, A), t(112, 150, 'DAC', D, 46), t(292, 150, 'DXB', D, 46), plane(250, 134, 1.9, C), p('M112 180H396', s=D, w=3, e='opacity=".35"'), *[r(112 + i * 98, 204, 74, 12, D, 6, 'opacity=".5"') + r(112 + i * 98, 228, 54, 18, D, 5) for i in range(3)], *[r(448 + i * 13, 122, [7, 3, 9, 4, 7, 3, 6][i], 128, D, 0) for i in range(7)])
S['track'] = p('M-10 286C120 286 120 214 220 214S330 142 420 142 540 70 660 70', s=A, w=14) + ''.join(c(x, y, 25, A) + c(x, y, 13, C if i == 3 else 'var(--t-bg)') for i, (x, y) in enumerate(((60, 280), (220, 214), (420, 142), (556, 84)))) + plane(320, 92, 4.6, C, 63) + ''.join(r(196 + i * 200, 256 - i * 72, 96 - i * 6, 12, B, 6) for i in range(2)) + r(36, 324, 80, 12, B, 6)
S['visa'] = g('rotate(6 230 190)', r(130, 46, 214, 290, A, 16), c(237, 164, 54, 'none', f'stroke="{D}" stroke-width="6"'), p('M183 164H291M237 110C209 140 209 188 237 218M237 110C265 140 265 188 237 218', s=D, w=5), r(181, 252, 112, 14, D, 7), r(203, 280, 68, 12, D, 6)) + g('rotate(-12 440 190)', r(356, 104, 214, 158, 'none', 14, f'stroke="{C}" stroke-width="9"'), r(372, 120, 182, 126, 'none', 7, f'stroke="{C}" stroke-width="3"'), t(390, 178, 'VISA', C, 48), t(393, 220, 'APPROVED', C, 25))
S['accounting'] = r(92, 60, 310, 330, A, 16) + ''.join(r(122, 98 + i * 40, 120, 14, D, 7) + r(300, 98 + i * 40, 72, 14, C if i == 4 else D, 7) for i in range(5)) + p('M122 278H372', s=D, w=4) + t(262, 326, '9,500', D, 33) + r(438, 206, 38, 154, B, 5) + r(490, 146, 38, 214, B, 5) + r(542, 82, 38, 278, C, 5)
S['web'] = r(96, 56, 450, 330, A, 16) + p('M96 104H546', s=D, w=3) + ''.join(c(124 + i * 22, 80, 6, [C, B, D][i]) for i in range(3)) + r(210, 68, 300, 24, 'none', 12, f'stroke="{D}" stroke-width="3"') + r(128, 134, 190, 24, D, 6) + r(128, 172, 150, 12, B, 6) + r(128, 194, 170, 12, B, 6) + r(128, 228, 104, 38, C, 7) + r(346, 134, 168, 132, B, 10) + p('M346 240l48-46 34 30 26-20 60 46', s=D, w=6) + ''.join(r(128 + i * 134, 298, 118, 90, D, 8, 'opacity=".22"') for i in range(3))
S['design'] = r(82, 66, 330, 228, A, 12) + c(194, 170, 62, C) + p('M232 252l74-128 74 128z', B) + ''.join(r(x - 8, y - 8, 16, 16, D, 3) for x in (82, 412) for y in (66, 294)) + g('rotate(38 500 190)', r(476, 60, 48, 190, B, 6), p('M476 250h48l-24 56z', A), p('M491 285h18l-9 21z', D), r(476, 60, 48, 28, C, 6)) + ''.join(r(82 + i * 54, 316, 42, 20, k, 5) for i, k in enumerate((A, B, C, D)))
STAR = 'M0-50C5-14 14-5 50 0 14 5 5 14 0 50-5 14-14 5-50 0-14-5-5-14 0-50z'
S['ai'] = r(70, 64, 330, 108, A, 20) + p('M112 168v40l44-40z', A) + r(100, 96, 220, 14, D, 7) + r(100, 126, 160, 14, D, 7) + r(220, 212, 350, 108, B, 20) + p('M528 316v36l-44-36z', B) + r(250, 244, 250, 14, A, 7) + r(250, 274, 180, 14, A, 7) + g('translate(486 112) scale(1.35)', p(STAR, C)) + g('translate(562 176) scale(.5)', p(STAR, C))
S['marketing'] = p('M84 330V282l108-60 92 32 116-92 98-52', s=B, w=12) + p('M450 96l62 6-24 58', s=B, w=12) + g('translate(214 150) rotate(-14)', p('M-96-26h70l122-60V104L-26 48h-70a18 18 0 0 1-18-18V-8a18 18 0 0 1 18-18z', A), p('M-70 48h46l16 74h-44z', D), p('M96-86v190', s=C, w=18)) + c(498, 268, 46, C) + p('M480 268l13 14 26-29', s='var(--t-bg)', w=9)
S['office'] = r(84, 54, 236, 310, D, 12) + ''.join(r(112, 92 + i * 30, w, 13, A, 6) for i, w in enumerate((180, 150, 172, 120))) + r(236, 122, 336, 220, A, 14) + ''.join(p(f'M236 {166 + i * 44}H572', s=D, w=3) for i in range(4)) + ''.join(p(f'M{320 + i * 84} 122V342', s=D, w=3) for i in range(3)) + r(236, 122, 336, 44, B, 14) + r(322, 212, 82, 42, C, 0)
S['refund'] = g('rotate(-8 270 170)', ticket(76, 92, 380, 170, A), t(106, 150, 'DAC-KUL', D, 36), r(106, 178, 170, 14, D, 7), r(106, 206, 110, 14, D, 7)) + c(484, 226, 88, C) + p('M526 206a46 46 0 1 0 4 34M530 178v32h-32', s='var(--t-bg)', w=13)
S['group'] = ''.join(c(x, y, q, k) + p(f'M{x - q * 1.75} 370c0-{q * 2.9} {q * 3.5}-{q * 2.9} {q * 3.5} 0z', k) for x, y, q, k in ((130, 168, 38, B), (490, 168, 38, B), (222, 146, 46, D), (398, 146, 46, D), (310, 118, 56, A))) + r(424, 40, 160, 62, C, 12) + t(450, 84, '10+', 'var(--t-bg)', 38)
S['job'] = r(86, 78, 220, 274, A, 14) + c(150, 146, 34, B) + r(200, 122, 78, 14, D, 7) + r(200, 148, 56, 12, D, 6) + ''.join(r(116, 206 + i * 30, w, 13, D, 6) for i, w in enumerate((160, 130, 150, 100))) + r(338, 92, 236, 96, B, 18) + p('M372 184v34l40-34z', B) + r(364, 122, 170, 13, A, 6) + r(364, 148, 120, 13, A, 6) + r(384, 238, 190, 76, C, 18) + p('M446 276l20 20 40-42', s='var(--t-bg)', w=12)
S['checklist'] = r(178, 50, 284, 330, A, 16) + r(256, 32, 128, 44, B, 12) + ''.join(r(212, 112 + i * 58, 34, 34, C if i < 3 else 'none', 7, f'stroke="{C}" stroke-width="4"') + (p(f'M{220} {129 + i * 58}l7 8 13-15', s=A, w=6) if i < 3 else '') + r(266, 122 + i * 58, w, 14, D, 7) for i, w in enumerate((150, 118, 140, 96)))
S['quote'] = r(166, 44, 292, 340, A, 16) + plane(214, 92, 2.4, C, 60) + r(258, 76, 130, 16, D, 8) + r(258, 102, 90, 12, D, 6) + ''.join(r(196, 150 + i * 36, 130, 13, D, 6) + r(366, 150 + i * 36, 62, 13, D, 6) for i in range(3)) + p('M196 262H428', s=D, w=4) + r(196, 284, 232, 48, C, 9)
os.makedirs(OUT, exist_ok=True)
for name, body in S.items():
    open(f'{OUT}/{name}.svg', 'w').write(f'<svg viewBox="0 0 640 360" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">{body}</svg>\n')
print(len(S), 'thumbnails')
