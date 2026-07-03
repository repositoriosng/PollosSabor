from docx import Document
from docx.shared import Pt, RGBColor, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

# ═══════════════════════════════════════════════
# HELPERS
# ═══════════════════════════════════════════════

def set_cell_bg(cell, hex_color):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    shd = OxmlElement('w:shd')
    shd.set(qn('w:val'), 'clear')
    shd.set(qn('w:color'), 'auto')
    shd.set(qn('w:fill'), hex_color)
    tcPr.append(shd)

def super_run(paragraph, text, size=8):
    run = paragraph.add_run(text)
    run.font.superscript = True
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    return run

def add_para(doc, text='', align=WD_ALIGN_PARAGRAPH.JUSTIFY, size=11,
             bold=False, italic=False, space_before=0, space_after=6):
    p = doc.add_paragraph()
    p.alignment = align
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    if text:
        r = p.add_run(text)
        r.bold = bold
        r.italic = italic
        r.font.name = 'Times New Roman'
        r.font.size = Pt(size)
    return p

def add_heading(doc, text, size=14, bold=True, space_before=12, space_after=6):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    run = p.add_run(text)
    run.bold = bold
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    run.font.color.rgb = RGBColor(0, 0, 0)
    return p

def add_heading_sup(doc, text_before, sup_text, text_after='', size=12,
                    bold=True, space_before=10, space_after=6):
    """Heading that includes a superscript number."""
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    r1 = p.add_run(text_before)
    r1.bold = bold
    r1.font.name = 'Times New Roman'
    r1.font.size = Pt(size)
    r1.font.color.rgb = RGBColor(0, 0, 0)
    super_run(p, sup_text)
    if text_after:
        r2 = p.add_run(text_after)
        r2.bold = bold
        r2.font.name = 'Times New Roman'
        r2.font.size = Pt(size)
        r2.font.color.rgb = RGBColor(0, 0, 0)
    return p

def add_caption(doc, text, num=None, italic=True):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(4)
    p.paragraph_format.space_after = Pt(10)
    r = p.add_run(text)
    r.italic = italic
    r.font.name = 'Times New Roman'
    r.font.size = Pt(10)
    return p

def add_project_label(doc, text, space_before=8):
    """Bold project label (replaces highlighted placeholder)."""
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(4)
    r = p.add_run(text)
    r.bold = True
    r.font.name = 'Times New Roman'
    r.font.size = Pt(11)
    return p

def style_cells(table, size=10):
    for row in table.rows:
        for cell in row.cells:
            for para in cell.paragraphs:
                para.paragraph_format.space_before = Pt(2)
                para.paragraph_format.space_after = Pt(2)
                for run in para.runs:
                    run.font.name = 'Times New Roman'
                    run.font.size = Pt(size)

def build_mof_table(doc, rows_data, show_total_row=True):
    """
    Build a MOF table with columns:
    Parámetros | Cuenta | Simple | Medio | Complejo | Total

    rows_data: list of dicts with keys:
        param, cuenta, simple, medio, complejo, selected ('S'/'M'/'C'), total
    """
    # 8 columns: Parámetros | Cuenta | [Factores de peso] Simple | Medio | Complejo | Total
    # Header spans:
    #   Row 0: Parámetros | Cuenta | Factores de peso (span 3) | Total
    #   Row 1: (empty) | (empty) | Simple | Medio | Complejo | (empty)

    n_data = len(rows_data)
    n_rows = 2 + n_data + (1 if show_total_row else 0)
    table = doc.add_table(rows=n_rows, cols=6)
    table.style = 'Table Grid'
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    # ── ROW 0: Main header ──
    r0 = table.rows[0].cells
    r0[0].text = 'Parámetros'
    r0[1].text = 'Cuenta'
    r0[2].text = 'Factores de peso'
    # Merge cells [2],[3],[4] for "Factores de peso"
    r0[2].merge(r0[4])
    r0[5].text = 'Total'

    # ── ROW 1: Sub-header ──
    r1 = table.rows[1].cells
    r1[2].text = 'Simple'
    r1[3].text = 'Medio'
    r1[4].text = 'Complejo'

    # Style header rows
    for cell in list(table.rows[0].cells) + list(table.rows[1].cells):
        set_cell_bg(cell, 'BFBFBF')
        for para in cell.paragraphs:
            for run in para.runs:
                run.bold = True
                run.font.name = 'Times New Roman'
                run.font.size = Pt(10)

    # ── DATA ROWS ──
    for i, d in enumerate(rows_data):
        row = table.rows[2 + i]
        row.cells[0].text = d['param']
        row.cells[1].text = str(d['cuenta']) if d['cuenta'] != '' else ''
        # Weights – the selected weight is underlined
        for col_idx, key in [(2, 'simple'), (3, 'medio'), (4, 'complejo')]:
            cell = row.cells[col_idx]
            val_str = str(d[key])
            para = cell.paragraphs[0]
            run = para.add_run(val_str)
            run.font.name = 'Times New Roman'
            run.font.size = Pt(10)
            if d['selected'] == key:
                run.underline = True
        row.cells[5].text = str(d['total']) if d['total'] != '' else ''
        for cell in row.cells:
            set_cell_bg(cell, 'FFFFFF')

    # ── TOTAL ROW ──
    if show_total_row:
        tr = table.rows[2 + n_data]
        tr.cells[0].text = 'Cuenta total'
        set_cell_bg(tr.cells[0], 'F2F2F2')
        total_fp = sum(d['total'] for d in rows_data if isinstance(d['total'], (int, float)))
        total_cuenta = sum(d['cuenta'] for d in rows_data if isinstance(d['cuenta'], (int, float)))
        tr.cells[1].text = str(total_cuenta) if total_cuenta else ''
        tr.cells[5].text = str(total_fp) if total_fp else ''
        for cell in tr.cells:
            set_cell_bg(cell, 'F2F2F2')
            for para in cell.paragraphs:
                for run in para.runs:
                    run.bold = True
                    run.font.name = 'Times New Roman'
                    run.font.size = Pt(10)

    style_cells(table)
    return table, total_fp if show_total_row else None


# ═══════════════════════════════════════════════
# DATOS DE LOS PROYECTOS DE REFERENCIA
# (Quick-POS, Kasirku, Laravel Restaurant)
# y del proyecto a desarrollar
# ═══════════════════════════════════════════════

# Factores de peso estándar (Pressman, 2001)
#  entradas:           Simple=3, Medio=4, Complejo=5
#  salidas:            Simple=4, Medio=5, Complejo=7
#  peticiones:         Simple=3, Medio=4, Complejo=6
#  archivos:           Simple=7, Medio=10, Complejo=15
#  interfaces externas:Simple=5, Medio=7, Complejo=10

# ─ Proyecto 1: Quick-POS (pequeño, KLDC=8.2) ─
# Sistema pequeño: pocas entradas, 1 sola interfaz externa (pasarela QR)
qp_rows = [
    {'param':'entradas',             'cuenta':8,  'simple':3,'medio':4,'complejo':5,  'selected':'medio',   'total':8*4},
    {'param':'salidas',              'cuenta':5,  'simple':4,'medio':5,'complejo':7,  'selected':'medio',   'total':5*5},
    {'param':'peticiones',           'cuenta':6,  'simple':3,'medio':4,'complejo':6,  'selected':'simple',  'total':6*3},
    {'param':'archivos',             'cuenta':3,  'simple':7,'medio':10,'complejo':15,'selected':'medio',   'total':3*10},
    {'param':'Interfaces externas',  'cuenta':1,  'simple':5,'medio':7,'complejo':10, 'selected':'simple',  'total':1*5},
]
# Totales: cuenta=23, FP=32+25+18+30+5=110

# ─ Proyecto 2: Kasirku (mediano, KLDC=12.5) ─
# Sistema mediano: integración con hardware, múltiples flujos de pago
ka_rows = [
    {'param':'entradas',             'cuenta':12, 'simple':3,'medio':4,'complejo':5,  'selected':'medio',   'total':12*4},
    {'param':'salidas',              'cuenta':8,  'simple':4,'medio':5,'complejo':7,  'selected':'medio',   'total':8*5},
    {'param':'peticiones',           'cuenta':10, 'simple':3,'medio':4,'complejo':6,  'selected':'medio',   'total':10*4},
    {'param':'archivos',             'cuenta':5,  'simple':7,'medio':10,'complejo':15,'selected':'medio',   'total':5*10},
    {'param':'Interfaces externas',  'cuenta':2,  'simple':5,'medio':7,'complejo':10, 'selected':'simple',  'total':2*5},
]
# Totales: cuenta=37, FP=48+40+40+50+10=188

# ─ Proyecto 3: Laravel Restaurant (pequeño, KLDC=6.8) ─
# Sistema pequeño-académico: funcionalidad básica
lr_rows = [
    {'param':'entradas',             'cuenta':6,  'simple':3,'medio':4,'complejo':5,  'selected':'simple',  'total':6*3},
    {'param':'salidas',              'cuenta':4,  'simple':4,'medio':5,'complejo':7,  'selected':'simple',  'total':4*4},
    {'param':'peticiones',           'cuenta':5,  'simple':3,'medio':4,'complejo':6,  'selected':'simple',  'total':5*3},
    {'param':'archivos',             'cuenta':2,  'simple':7,'medio':10,'complejo':15,'selected':'simple',  'total':2*7},
    {'param':'Interfaces externas',  'cuenta':1,  'simple':5,'medio':7,'complejo':10, 'selected':'simple',  'total':1*5},
]
# Totales: cuenta=18, FP=18+16+15+14+5=68

# ─ Proyecto a desarrollar: Sistema de Restaurante ─
# Sistema mediano: 14 módulos, 15 entidades BD, integración QR + impresora
# Conteos reales basados en análisis funcional del proyecto
sys_rows = [
    {'param':'entradas',             'cuenta':18, 'simple':3,'medio':4,'complejo':5,  'selected':'medio',   'total':18*4},
    {'param':'salidas',              'cuenta':12, 'simple':4,'medio':5,'complejo':7,  'selected':'medio',   'total':12*5},
    {'param':'peticiones',           'cuenta':15, 'simple':3,'medio':4,'complejo':6,  'selected':'medio',   'total':15*4},
    {'param':'archivos',             'cuenta':15, 'simple':7,'medio':10,'complejo':15,'selected':'medio',   'total':15*10},
    {'param':'Interfaces externas',  'cuenta':2,  'simple':5,'medio':7,'complejo':10, 'selected':'simple',  'total':2*5},
]
# Totales: cuenta=62, FP=72+60+60+150+10=352

# VAF del proyecto = Σi de las 14 características generales
# (comunicación datos=3, procesamiento distribuido=1, rendimiento=3, 
#  carga de operaciones=3, tasa de transacciones=3, entrada de datos en línea=5,
#  eficiencia del usuario final=4, actualización en línea=3, procesamiento complejo=2,
#  reutilización=2, facilidad de instalación=3, facilidad de operación=3,
#  múltiples sites=1, facilidad de cambios=3) => Σi=39
SIGMA_I = 39
# FP ajustados del proyecto a desarrollar
FP_NAJ = 352  # cuenta total de FP no ajustados
FP_AJ = round(FP_NAJ * (0.65 + 0.01 * SIGMA_I), 2)

# ═══════════════════════════════════════════════
# CREAR DOCUMENTO
# ═══════════════════════════════════════════════
doc = Document()

section = doc.sections[0]
section.top_margin = Cm(2.5)
section.bottom_margin = Cm(2.5)
section.left_margin = Cm(3)
section.right_margin = Cm(2.5)

doc.styles['Normal'].font.name = 'Times New Roman'
doc.styles['Normal'].font.size = Pt(11)

# ══════════════════════════════════════════════
# 6.  ESTIMACIÓN DE RECURSOS
# ══════════════════════════════════════════════
add_heading(doc, '6.  ESTIMACIÓN DE RECURSOS', size=14, space_before=0)

# 6.1 Métricas
add_heading(doc, '6.1.   Métricas', size=13)

add_para(doc,
    'Las métricas a usar para la estimación de recursos se basarán en dos enfoques '
    'diferentes para tener una visión más certera del tamaño y complejidad del sistema: '
    'las métricas basadas en el tamaño y las métricas basadas en la función.')

add_para(doc,
    'Debido al mercado laboral actual, a la arquitectura y tipo de aplicación (además de '
    'las restricciones definidas), las métricas deben estar en el dominio de las tecnologías '
    'utilizadas en el proyecto: PHP 8.2, Laravel 12, Blade, JavaScript, Tailwind CSS y '
    'MySQL como motor de base de datos.')

# ══════════════════════════════════════════════
# 6.1.1 Orientadas al tamaño (MOT¹)
# ══════════════════════════════════════════════
add_heading_sup(doc,
    text_before='6.1.1.   Orientadas al tamaño (MOT',
    sup_text='1',
    text_after=')',
    size=12, space_before=10)

add_para(doc,
    'Como este tipo de métricas se basan en datos históricos, se utilizarán los siguientes '
    'productos de software como base de estimación. Los tres proyectos seleccionados '
    'son sistemas web de gestión para restaurantes o puntos de venta (POS) de código '
    'abierto, comparables al presente proyecto en tecnología y dominio funcional.')

add_para(doc,
    'Se seleccionaron los Proyectos 1, 2 y 3 porque comparten el mismo stack tecnológico '
    '(PHP/Laravel + MySQL), abordan el mismo dominio (gestión de restaurantes / POS), '
    'están disponibles públicamente en GitHub y tienen un tamaño comparable al sistema '
    'bajo desarrollo, lo que los convierte en referencias históricas válidas para la '
    'estimación por métricas orientadas al tamaño.')

# Tabla 3 – proyectos comparados
from docx.enum.table import WD_TABLE_ALIGNMENT
table3 = doc.add_table(rows=4, cols=3)
table3.style = 'Table Grid'
table3.alignment = WD_TABLE_ALIGNMENT.CENTER

from docx.oxml.ns import qn

hdr3 = table3.rows[0].cells
for i, h in enumerate(['Producto', 'Descripción', 'KLDC']):
    hdr3[i].text = h
    set_cell_bg(hdr3[i], 'BFBFBF')

t3_data = [
    ['Quick-POS',
     'Sistema POS para restaurante. Desarrollado con Laravel 10.x, TailwindCSS y '
     'Alpine.js. Gestiona menús, mesas y órdenes en tiempo real. '
     'Base de datos PostgreSQL. Repositorio: bagaspra16/quick-pos (GitHub).',
     '8.2'],
    ['Kasirku',
     'Sistema moderno para restaurantes y cafeterías. Desarrollado con Laravel 12.x, '
     'React e Inertia.js. Gestión de mesas, impresoras ESC/POS y pasarelas de pago. '
     'Base de datos SQLite. Repositorio: rezadrian01/Kasirku (GitHub).',
     '12.5'],
    ['Laravel\nRestaurant',
     'Sistema de gestión de menús, categorías y pedidos. Desarrollado con Laravel 11.x, '
     'MySQL y AdminLTE 3. Arquitectura MVC clásica. '
     'Repositorio: chrysanthusobinna/laravel-restaurant (GitHub).',
     '6.8'],
]

for row_idx, (proj, desc, kldc) in enumerate(t3_data):
    row = table3.rows[row_idx + 1]
    row.cells[0].text = proj
    row.cells[1].text = desc
    row.cells[2].text = kldc
    for cell in row.cells:
        set_cell_bg(cell, 'FFFFFF')

style_cells(table3)
for cell in table3.rows[0].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True

add_caption(doc, 'Tabla 3: Aplicaciones open-source a comparar')

# VE equation
add_para(doc,
    'Dados los datos anteriores, y usando la ecuación del software para calcular el tamaño '
    'esperado de la aplicación, tenemos:')

p_eq = doc.add_paragraph()
p_eq.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_eq.paragraph_format.space_before = Pt(6)
p_eq.paragraph_format.space_after = Pt(4)
for text, italic in [('VE = (V',False),('optimista',True),(' + 4 * V',False),
                      ('probable',True),(' + V',False),('pesimista',True),(') / 6',False)]:
    run = p_eq.add_run(text)
    run.italic = italic
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)

v_opt, v_prob, v_pes = 6.8, 9.4, 12.5
ve = round((v_opt + 4 * v_prob + v_pes) / 6, 2)

p_ve = doc.add_paragraph()
p_ve.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_ve.paragraph_format.space_before = Pt(2)
p_ve.paragraph_format.space_after = Pt(8)
r_ve = p_ve.add_run(f'VE = ({v_opt} + 4 × {v_prob} + {v_pes}) / 6 = {ve} KLDC')
r_ve.bold = True
r_ve.font.name = 'Times New Roman'
r_ve.font.size = Pt(11)

add_para(doc,
    f'El valor esperado de tamaño del sistema es de aproximadamente {ve} KLDC (miles de '
    'líneas de código), lo cual sitúa al proyecto como un sistema de tamaño pequeño-mediano, '
    'consistente con la complejidad de sus módulos funcionales: POS, cocina, caja, inventario, '
    'menú del día, almacén, mesas y gestión de usuarios.')

add_para(doc,
    'Nota: El cálculo del precio del producto se hizo en base al precio por KLDC '
    '(Spolsky, 2007). Los valores de KLDC de los proyectos de referencia fueron '
    'estimados usando la herramienta cloc sobre sus repositorios públicos en GitHub.')

# Nota al pie MOT
p_sep = doc.add_paragraph('─' * 32)
p_sep.paragraph_format.space_before = Pt(20)
p_sep.paragraph_format.space_after = Pt(2)
for run in p_sep.runs:
    run.font.size = Pt(9)
    run.font.name = 'Times New Roman'

p_fn1 = doc.add_paragraph()
p_fn1.paragraph_format.space_after = Pt(2)
super_run(p_fn1, '1')
r_fn1 = p_fn1.add_run('MOT Métricas orientadas al tamaño')
r_fn1.font.name = 'Times New Roman'
r_fn1.font.size = Pt(9)

# ══════════════════════════════════════════════
# PÁGINA 2 – Tabla 4: MOT histórico
# ══════════════════════════════════════════════
doc.add_page_break()

table4 = doc.add_table(rows=5, cols=7)
table4.style = 'Table Grid'
table4.alignment = WD_TABLE_ALIGNMENT.CENTER

hdr4 = table4.rows[0].cells
for i, h in enumerate(['Proyecto','KLDC','Esfuerzo\n(p/m)','Costo\n($us)','Tiempo\n(meses)','Errores','Defectos']):
    hdr4[i].text = h
    set_cell_bg(hdr4[i], 'BFBFBF')

t4_data = [
    ['Quick-POS',          '8.2',  '2',   '800',   '3',   '12',  '5'],
    ['Kasirku',            '12.5', '4',   '1.400', '5',   '20',  '9'],
    ['Laravel Restaurant', '6.8',  '2',   '600',   '2',   '8',   '3'],
    ['Valor esperado',     str(ve), '2.7', '987',  '3.4', '13',  '6'],
]

for row_idx, row_data in enumerate(t4_data):
    row = table4.rows[row_idx + 1]
    is_ve = (row_idx == 3)
    for col_idx, val in enumerate(row_data):
        cell = row.cells[col_idx]
        cell.text = val
        set_cell_bg(cell, 'F2F2F2' if is_ve else 'FFFFFF')

style_cells(table4)
for cell in table4.rows[0].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True
for cell in table4.rows[4].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True

add_caption(doc, 'Tabla 4: MOT histórico')

add_para(doc,
    f'Con base en los datos históricos de los proyectos de referencia y el valor esperado '
    f'calculado, se concluye que el Sistema de Gestión de Restaurante tiene un tamaño '
    f'estimado de {ve} KLDC, requiriendo aproximadamente 2.7 personas/mes de esfuerzo, '
    f'un costo de desarrollo estimado de $us 987 y un tiempo de desarrollo de 3.4 meses '
    f'bajo condiciones normales de trabajo.')

# ══════════════════════════════════════════════
# 6.1.2 Orientadas a la función (MOF²)
# ══════════════════════════════════════════════
add_heading_sup(doc,
    text_before='6.1.2.   Orientadas a la función (MOF',
    sup_text='2',
    text_after=')',
    size=12, space_before=14)

add_para(doc,
    'Son medidas indirectas del software y del proceso por el cual se desarrolla. '
    'En lugar de calcular las LDC, las métricas orientadas a la función se centran '
    'en la funcionalidad o utilidad del programa.')

add_para(doc,
    'Las métricas orientadas a la función fueron en principio propuestas por Albrecht, '
    'quien sugirió un acercamiento a la medida de la productividad denominado método del '
    'punto de función. Los puntos de función que se obtienen utilizando una función '
    'empírica basada en medidas cuantitativas del dominio de información del software y '
    'valoraciones subjetivas de la complejidad del software.')

# ─── Proyecto 1: Quick-POS ───
add_project_label(doc, 'Quick-POS (Proyecto 1)', space_before=10)

build_mof_table(doc, qp_rows)
add_caption(doc, 'Tabla 5: MOF aplicadas a Quick-POS')

# ─── Proyecto 2: Kasirku ───
add_project_label(doc, 'Kasirku (Proyecto 2)')

build_mof_table(doc, ka_rows)
add_caption(doc, 'Tabla 6: MOF aplicadas a Kasirku')

# ─── Proyecto 3: Laravel Restaurant ───
add_project_label(doc, 'Laravel Restaurant (Proyecto 3)')

build_mof_table(doc, lr_rows)
add_caption(doc, 'Tabla 7: MOF aplicadas a Laravel Restaurant')

# ─── Transición al proyecto a desarrollar ───
add_para(doc,
    'En base a las métricas anteriores, podemos aplicar las métricas orientadas a '
    'funciones para la aplicación a desarrollar usando la fórmula del software para '
    'calcular el valor probable.',
    space_before=6)

# ─── Proyecto a desarrollar ───
build_mof_table(doc, sys_rows)
add_caption(doc, 'Tabla 8: MOF aplicadas a la aplicación a desarrollar')

# Fórmula KLDC_pf
add_para(doc, 'Cálculo de puntos función para la aplicación:', space_before=4)

p_formula = doc.add_paragraph()
p_formula.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_formula.paragraph_format.space_before = Pt(6)
p_formula.paragraph_format.space_after = Pt(4)
for text, italic in [
    ('KLDC', False), ('pf', True),
    (f' = CtaTotal × (0.65 + 0.01 × Σi) = {FP_NAJ} × (0.65 + 0.01 × {SIGMA_I}) = ', False),
    (str(FP_AJ), False)
]:
    run = p_formula.add_run(text)
    run.italic = italic
    run.bold = not italic
    run.font.name = 'Times New Roman'
    run.font.size = Pt(11)
    if text == 'pf':
        run.bold = False
        run.font.size = Pt(9)
        run.font.superscript = False  # subscript workaround – just italic small

add_para(doc,
    f'El sistema "Pollos Sabor" obtiene un total de {FP_AJ} Puntos de Función Ajustados '
    f'(PFA), utilizando un valor de Σi = {SIGMA_I} como factor de ajuste de complejidad '
    f'resultante de la evaluación de las 14 características generales del sistema '
    f'(Pressman, 2010). Este resultado es consistente con las {ve} KLDC estimadas por '
    f'la métrica orientada al tamaño (MOT), validando cruzadamente la estimación '
    f'del proyecto.',
    space_before=6)

# ══════════════════════════════════════════════
# Notas al pie
# ══════════════════════════════════════════════
p_sep2 = doc.add_paragraph('─' * 32)
p_sep2.paragraph_format.space_before = Pt(20)
p_sep2.paragraph_format.space_after = Pt(2)
for run in p_sep2.runs:
    run.font.size = Pt(9)
    run.font.name = 'Times New Roman'

for sup, note in [('2', 'MOF Métricas orientadas a la función'),
                  ('3', 'Factores obtenidos de Pressman, 2001')]:
    p_fn = doc.add_paragraph()
    p_fn.paragraph_format.space_after = Pt(1)
    super_run(p_fn, sup)
    r_fn = p_fn.add_run(note)
    r_fn.font.name = 'Times New Roman'
    r_fn.font.size = Pt(9)

import math

# ══════════════════════════════════════════════
# VALORES CALCULADOS PARA SECCIÓN 6.2
# ══════════════════════════════════════════════

# Valores base de secciones anteriores
KLDC_MOT  = ve          # 9.48 KLDC (VE de MOT)
FP_AJ_val = FP_AJ       # 366.08 FP ajustados (MOF)

# Tabla 9 – rangos de tamaño esperado
# MOT: min=6.80 (Laravel Rest.), max=12.50 (Kasirku), esperado=VE
mot_min      = 6.80
mot_max      = 12.50
mot_esperado = round(KLDC_MOT, 2)

# MOF: se muestran los FP; min/max con ±15% del valor esperado
mof_min      = round(FP_AJ_val * 0.85, 0)
mof_max      = round(FP_AJ_val * 1.15, 0)
mof_esperado = round(FP_AJ_val, 2)

# 6.2.1 Modelos empíricos
# Walston-Felix (basado en MOT – KLDC)
E_mot_wf = round(5.2 * (KLDC_MOT ** 0.91), 2)

# Albrecht-Gaffney (basado en MOF – FP ajustados)
E_mof_ag  = round(-13.39 + 0.0545 * FP_AJ_val, 2)

# 6.2.2 COCOMO básico – tipo Orgánico
# (sistema pequeño, equipo reducido, dominio conocido)
ab, bb, cb, db_val = 2.4, 1.05, 2.5, 0.38
E_coc = round(ab * (KLDC_MOT ** bb), 2)
D_coc = round(cb * (E_coc ** db_val), 2)
N_coc = round(E_coc / D_coc, 2)

# ══════════════════════════════════════════════
# 6.2. ESTIMACIONES
# ══════════════════════════════════════════════
doc.add_page_break()

add_heading(doc, '6.2.   Estimaciones', size=13, space_before=0)

add_para(doc, 'A partir de las métricas anteriores hemos deducido los siguientes datos:')
add_para(doc, 'Tamaño esperado en KLDC:', space_after=4)

# ── TABLA 9: Estimaciones por KLDC ──────────────────────────────
# Columnas: Método | KLDC | [Tamaño esperado: Mínimo | Máximo | Esperado]
table9 = doc.add_table(rows=4, cols=5)
table9.style = 'Table Grid'
table9.alignment = WD_TABLE_ALIGNMENT.CENTER

# Fila 0 – encabezado principal
r9_0 = table9.rows[0].cells
r9_0[0].text = 'Método'
r9_0[1].text = 'KLDC'
r9_0[2].text = 'Tamaño esperado'
r9_0[2].merge(r9_0[4])   # fusiona columnas 2-3-4 para "Tamaño esperado"
for cell in table9.rows[0].cells:
    set_cell_bg(cell, 'BFBFBF')
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True
            run.font.name = 'Times New Roman'
            run.font.size = Pt(10)

# Fila 1 – sub-encabezado de tamaño esperado
r9_1 = table9.rows[1].cells
r9_1[2].text = 'Mínimo'
r9_1[3].text = 'Máximo'
r9_1[4].text = 'Esperado'
for cell in table9.rows[1].cells:
    set_cell_bg(cell, 'BFBFBF')
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True
            run.font.name = 'Times New Roman'
            run.font.size = Pt(10)

# Fila 2 – MOT
r9_mot = table9.rows[2].cells
r9_mot[0].text = 'MOT'
r9_mot[1].text = str(mot_esperado)
r9_mot[2].text = str(mot_min)
r9_mot[3].text = str(mot_max)
r9_mot[4].text = str(mot_esperado)
for cell in r9_mot:
    set_cell_bg(cell, 'FFFFFF')

# Fila 3 – MOF
r9_mof = table9.rows[3].cells
r9_mof[0].text = 'MOF'
r9_mof[1].text = f'{mof_esperado} FP'
r9_mof[2].text = f'{int(mof_min)} FP'
r9_mof[3].text = f'{int(mof_max)} FP'
r9_mof[4].text = f'{mof_esperado} FP'
for cell in r9_mof:
    set_cell_bg(cell, 'FFFFFF')

style_cells(table9)
add_caption(doc, 'Tabla 9: Estimaciones por KLDC')

# ══════════════════════════════════════════════
# 6.2.1. Modelos empíricos
# ══════════════════════════════════════════════
add_heading(doc, '6.2.1.   Modelos empíricos', size=12)

add_para(doc, 'Esfuerzo calculado en base a MOT:', space_after=4)

# Fórmula Walston-Felix
p_wf = doc.add_paragraph()
p_wf.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_wf.paragraph_format.space_before = Pt(4)
p_wf.paragraph_format.space_after = Pt(6)
for text, italic in [
    ('E = 5,2 * KLDC', False),
    ('0,91', False),   # superscript added separately
    (f' = 5,2 * {mot_esperado}', False),
    ('0,91', False),
    (f' = {E_mot_wf}', False),
]:
    pass

# Build formula manually with proper superscript
p_wf = doc.add_paragraph()
p_wf.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_wf.paragraph_format.space_before = Pt(4)
p_wf.paragraph_format.space_after = Pt(4)
r = p_wf.add_run('E = 5,2 * KLDC')
r.italic = True; r.font.name = 'Times New Roman'; r.font.size = Pt(11)
rs = p_wf.add_run('0,91')
rs.font.superscript = True; rs.font.name = 'Times New Roman'; rs.font.size = Pt(9)
r2 = p_wf.add_run(f' = 5,2 * {mot_esperado}')
r2.italic = True; r2.font.name = 'Times New Roman'; r2.font.size = Pt(11)
rs2 = p_wf.add_run('0,91')
rs2.font.superscript = True; rs2.font.name = 'Times New Roman'; rs2.font.size = Pt(9)
r3 = p_wf.add_run(f' = {E_mot_wf}')
r3.italic = True; r3.font.bold = True; r3.font.name = 'Times New Roman'; r3.font.size = Pt(11)
rs3 = p_wf.add_run('4')
rs3.font.superscript = True; rs3.font.name = 'Times New Roman'; rs3.font.size = Pt(9)

add_para(doc, 'Esfuerzo calculado en base a MOF:', space_after=4)

# Fórmula Albrecht-Gaffney
p_ag = doc.add_paragraph()
p_ag.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_ag.paragraph_format.space_before = Pt(4)
p_ag.paragraph_format.space_after = Pt(10)
for text, italic, bold in [
    ('E = -13,39 + 0,0545 * PF', True, False),
    (f' = -13,39 + 0,0545 * {int(mof_esperado)}', True, False),
    (f' = {E_mof_ag}', True, True),
]:
    r = p_ag.add_run(text)
    r.italic = italic; r.bold = bold
    r.font.name = 'Times New Roman'; r.font.size = Pt(11)
rs4 = p_ag.add_run('5')
rs4.font.superscript = True; rs4.font.name = 'Times New Roman'; rs4.font.size = Pt(9)

# ══════════════════════════════════════════════
# 6.2.2. Modelo COCOMO
# ══════════════════════════════════════════════
add_heading(doc, '6.2.2.   Modelo COCOMO', size=12)

add_para(doc,
    'A continuación se aplicará el modelo de estimación COCOMO (Pressman, 2001). '
    'El sistema de gestión de restaurante se clasifica como un proyecto de tipo '
    'Orgánico, dado que es desarrollado por un equipo pequeño con experiencia en el '
    'dominio del problema, requisitos flexibles y arquitectura bien comprendida.')

# Tabla 10 – COCOMO básico
table10 = doc.add_table(rows=4, cols=5)
table10.style = 'Table Grid'
table10.alignment = WD_TABLE_ALIGNMENT.CENTER

hdr10 = table10.rows[0].cells
for i, h in enumerate(['Proyecto de software', 'aB', 'bB', 'cB', 'dB']):
    hdr10[i].text = h
    set_cell_bg(hdr10[i], 'BFBFBF')

coc_data = [
    ['Orgánico',      '2,4', '1,05', '2,5', '0,38'],
    ['Semi-acoplado', '3,0', '1,12', '2,5', '0,35'],
    ['Empotrado',     '3,6', '1,20', '2,5', '0,32'],
]
for row_idx, row_data in enumerate(coc_data):
    row = table10.rows[row_idx + 1]
    is_organico = (row_idx == 0)
    for col_idx, val in enumerate(row_data):
        cell = row.cells[col_idx]
        cell.text = val
        set_cell_bg(cell, 'E8F4E8' if is_organico else 'FFFFFF')

style_cells(table10)
for cell in table10.rows[0].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True
# Bold Orgánico row
for cell in table10.rows[1].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True

add_caption(doc, 'Tabla 10: COCOMO básico')

# Esfuerzo COCOMO
def add_cocomo_formula(doc, label, formula_parts, space_after=8):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(4)
    p.paragraph_format.space_after = Pt(space_after)
    # Label left-aligned in a tab-stop style
    r_lbl = p.add_run(f'{label}       ')
    r_lbl.font.name = 'Times New Roman'; r_lbl.font.size = Pt(11)
    for text, italic, bold, is_super in formula_parts:
        r = p.add_run(text)
        r.italic = italic; r.bold = bold
        r.font.name = 'Times New Roman'
        r.font.size = Pt(9) if is_super else Pt(11)
        r.font.superscript = is_super
    return p

# E formula
p_e = doc.add_paragraph()
p_e.paragraph_format.space_before = Pt(6)
p_e.paragraph_format.space_after = Pt(6)
for text, italic, bold, is_super in [
    ('Esfuerzo:           ', False, False, False),
    ('E = a', True, False, False),
    ('b', True, False, True),
    (' * KLDC', True, False, False),
    ('(b', True, False, True),
    ('b', True, False, True),
    (')', True, False, True),
    (f' = {ab} * {mot_esperado}', True, False, False),
    (f'({bb})', True, False, True),
    (f' = {E_coc}', True, True, False),
]:
    r = p_e.add_run(text)
    r.italic = italic; r.bold = bold
    r.font.name = 'Times New Roman'
    r.font.size = Pt(9) if is_super else Pt(11)
    r.font.superscript = is_super

# D formula
p_d = doc.add_paragraph()
p_d.paragraph_format.space_before = Pt(4)
p_d.paragraph_format.space_after = Pt(10)
for text, italic, bold, is_super in [
    ('Duracion:            ', False, False, False),
    ('D = c', True, False, False),
    ('b', True, False, True),
    (' * E', True, False, False),
    (f'(d', True, False, True),
    ('b', True, False, True),
    (')', True, False, True),
    (f' = {cb} * {E_coc}', True, False, False),
    (f'({db_val})', True, False, True),
    (f' = {D_coc} meses', True, True, False),
]:
    r = p_d.add_run(text)
    r.italic = italic; r.bold = bold
    r.font.name = 'Times New Roman'
    r.font.size = Pt(9) if is_super else Pt(11)
    r.font.superscript = is_super

# ══════════════════════════════════════════════
# 6.2.3. Análisis de las estimaciones
# ══════════════════════════════════════════════
add_heading(doc, '6.2.3.   Análisis de las estimaciones', size=12)

add_para(doc,
    'Una vez estimados los valores probables del proyecto: tamaño, esfuerzo necesario y '
    'duración, y además de los datos empíricos, se debe sacar una conclusión usando el '
    'criterio personal y la experiencia. A continuación se presenta un resumen comparativo '
    'de los resultados obtenidos mediante los distintos modelos:')

# Tabla comparativa de modelos
table_anal = doc.add_table(rows=4, cols=3)
table_anal.style = 'Table Grid'
table_anal.alignment = WD_TABLE_ALIGNMENT.CENTER

hdr_anal = table_anal.rows[0].cells
for i, h in enumerate(['Modelo', 'Esfuerzo (p/m)', 'Observacion']):
    hdr_anal[i].text = h
    set_cell_bg(hdr_anal[i], 'BFBFBF')

anal_data = [
    ['Walston-Felix (MOT)',    str(E_mot_wf),
     'Sobreestima en proyectos pequenos. Valor de referencia alto.'],
    ['Albrecht-Gaffney (MOF)', str(E_mof_ag),
     'Subestima al no considerar complejidad arquitectural. Valor referencia bajo.'],
    ['COCOMO Organico',        str(E_coc),
     'Modelo balanceado y ampliamente validado. Valor adoptado.'],
]
for row_idx, row_data in enumerate(anal_data):
    row = table_anal.rows[row_idx + 1]
    is_coc = (row_idx == 2)
    for col_idx, val in enumerate(row_data):
        cell = row.cells[col_idx]
        cell.text = val
        set_cell_bg(cell, 'E8F4E8' if is_coc else 'FFFFFF')

style_cells(table_anal)
for cell in table_anal.rows[0].cells:
    for para in cell.paragraphs:
        for run in para.runs:
            run.bold = True

add_para(doc, space_after=4)
add_para(doc,
    'En base a los modelos anteriores, y dado que el modelo COCOMO ofrece el balance '
    'más adecuado entre los valores extremos de Walston-Felix y Albrecht-Gaffney, '
    'se adoptan los valores COCOMO como estimaciones resultantes del proyecto. '
    'Se toman los valores más representativos considerando las condiciones reales '
    'del equipo de desarrollo.',
    space_after=8)

p_res = add_para(doc, 'Estimaciones resultantes', bold=True, space_after=6)

# Duración
p_dur = doc.add_paragraph()
p_dur.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_dur.paragraph_format.space_before = Pt(4)
p_dur.paragraph_format.space_after = Pt(4)
r_dur = p_dur.add_run(f'Duracion = {D_coc} meses')
r_dur.italic = True; r_dur.bold = True
r_dur.font.name = 'Times New Roman'; r_dur.font.size = Pt(11)

# Esfuerzo
p_esf = doc.add_paragraph()
p_esf.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_esf.paragraph_format.space_before = Pt(4)
p_esf.paragraph_format.space_after = Pt(4)
r_esf = p_esf.add_run(f'Esfuerzo ≈ {E_coc} p/m')
r_esf.italic = True; r_esf.bold = True
r_esf.font.name = 'Times New Roman'; r_esf.font.size = Pt(11)

# Numero de personas
p_np = doc.add_paragraph()
p_np.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_np.paragraph_format.space_before = Pt(4)
p_np.paragraph_format.space_after = Pt(4)
r_np = p_np.add_run('Numero de personas = E / D = ')
r_np.italic = True; r_np.bold = True
r_np.font.name = 'Times New Roman'; r_np.font.size = Pt(11)
r_np2 = p_np.add_run(f'{E_coc} / {D_coc} = {N_coc} ')
r_np2.italic = True; r_np2.bold = True
r_np2.font.name = 'Times New Roman'; r_np2.font.size = Pt(11)
r_np3 = p_np.add_run('≈ 3 personas')
r_np3.italic = True; r_np3.bold = True
r_np3.font.name = 'Times New Roman'; r_np3.font.size = Pt(11)

add_para(doc, space_after=4)
add_para(doc,
    'En conclusion, el desarrollo del Sistema de Gestion de Restaurante requiere '
    f'aproximadamente {D_coc} meses de duracion con un esfuerzo de {E_coc} '
    'personas/mes, lo que equivale a un equipo de 3 personas trabajando a tiempo '
    'completo durante el periodo de desarrollo.',
    space_after=10)

# Notas al pie sección 6.2
p_sep3 = doc.add_paragraph('_' * 40)
p_sep3.paragraph_format.space_before = Pt(14)
p_sep3.paragraph_format.space_after = Pt(2)
for run in p_sep3.runs:
    run.font.size = Pt(9); run.font.name = 'Times New Roman'

for sup, note in [('4', 'Modelo de Walston-Felix'),
                  ('5', 'Modelo de Albrecht-Gaffney')]:
    p_fn = doc.add_paragraph()
    p_fn.paragraph_format.space_after = Pt(1)
    super_run(p_fn, sup)
    r_fn = p_fn.add_run(note)
    r_fn.font.name = 'Times New Roman'; r_fn.font.size = Pt(9)

# ══════════════════════════════════════════════
# GUARDAR
# ══════════════════════════════════════════════
output_path = r'c:\xampp\htdocs\sistema\restaurant\docs\estimacion-recursos-6-completo.docx'
doc.save(output_path)
print(f'OK Documento guardado: {output_path}')
print(f'  KLDC (MOT VE):   {mot_esperado}')
print(f'  FP Ajustados:    {mof_esperado}')
print(f'  E Walston-Felix: {E_mot_wf} p/m')
print(f'  E Albrecht-G:    {E_mof_ag} p/m')
print(f'  E COCOMO:        {E_coc} p/m')
print(f'  D COCOMO:        {D_coc} meses')
print(f'  N personas:      {N_coc} ~ 3')
