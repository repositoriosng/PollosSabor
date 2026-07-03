import docx
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

def add_superscript(paragraph, text_normal, text_super):
    run = paragraph.add_run(text_normal)
    run_super = paragraph.add_run(text_super)
    run_super.font.superscript = True

doc = docx.Document()

# Styles
style = doc.styles['Normal']
font = style.font
font.name = 'Times New Roman'
font.size = Pt(11)

# Heading 1
heading = doc.add_heading('6. ESTIMACIÓN DE RECURSOS', level=1)
heading.style.font.name = 'Times New Roman'
heading.style.font.color.rgb = docx.shared.RGBColor(0, 0, 0)
heading.style.font.bold = True
heading.style.font.size = Pt(14)

# Heading 2
h2 = doc.add_heading('6.1. Métricas', level=2)
h2.style.font.name = 'Times New Roman'
h2.style.font.color.rgb = docx.shared.RGBColor(0, 0, 0)
h2.style.font.bold = True
h2.style.font.size = Pt(13)

# Par 1
p1 = doc.add_paragraph('Las métricas a usar para la estimación de recursos se basarán en dos enfoques diferentes para tener una visión más certera del tamaño y complejidad del sistema, las métricas basadas en el tamaño y las métricas basadas en la función.')
p1.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Par 2
p2 = doc.add_paragraph('Debido al mercado laboral actual, a la arquitectura y tipo de aplicación (además de las restricciones definidas), las métricas deben estar en el dominio de las tecnologías <lenguajes utilizados en el proyecto>.')
p2.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Heading 3
h3 = doc.add_heading(level=3)
add_superscript(h3, '6.1.1. Orientadas al tamaño (MOT', '1')
h3.add_run(')')
h3.style.font.name = 'Times New Roman'
h3.style.font.color.rgb = docx.shared.RGBColor(0, 0, 0)
h3.style.font.bold = True
h3.style.font.size = Pt(12)

# Par 3
p3 = doc.add_paragraph('Como este tipo de métricas se basan en datos históricos, se utilizarán los siguientes productos de software como base de estimación.')
p3.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Par 4
p4 = doc.add_paragraph('<Indicar porque fueron seleccionados los proyectos 1, 2 y 3>.')
p4.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Table 1
table1 = doc.add_table(rows=4, cols=3)
table1.style = 'Table Grid'

# Header Row
hdr_cells = table1.rows[0].cells
hdr_cells[0].text = 'Producto'
hdr_cells[1].text = 'Descripción'
hdr_cells[2].text = 'KLDC'

for cell in hdr_cells:
    for paragraph in cell.paragraphs:
        for run in paragraph.runs:
            run.font.bold = True
    shading_elm = OxmlElement('w:shd')
    shading_elm.set(qn('w:fill'), 'D9D9D9')
    cell._tc.get_or_add_tcPr().append(shading_elm)

# Row 1
row_cells = table1.rows[1].cells
row_cells[0].text = '<Proyecto1>'
row_cells[1].text = '<Descripción del proyecto, tipo de software, tamaño, lenguaje>.'
row_cells[2].text = '<Kldc1>'

# Row 2
row_cells = table1.rows[2].cells
row_cells[0].text = '<Proyecto2>'
row_cells[1].text = '<Descripción del proyecto, tipo de software, tamaño, lenguaje>.'
row_cells[2].text = '<Kldc2>'

# Row 3
row_cells = table1.rows[3].cells
row_cells[0].text = '<Proyecto3>'
row_cells[1].text = '<Descripción del proyecto, tipo de software, tamaño, lenguaje>.'
row_cells[2].text = '<Kldc3>'

# Table caption
p_caption = doc.add_paragraph('Tabla 3: Aplicaciones open-source a comparar')
p_caption.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_caption.style.font.italic = True

# Par 5
p5 = doc.add_paragraph('Dados los datos anteriores, y usando la ecuación del software para calcular el tamaño esperado de la aplicación, tenemos:')
p5.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Equation
p_eq = doc.add_paragraph('VE = (V')
p_eq.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_eq.add_run('optimista').font.italic = True
p_eq.add_run(' + 4 * V')
p_eq.add_run('probable').font.italic = True
p_eq.add_run(' + V')
p_eq.add_run('pesimista').font.italic = True
p_eq.add_run(')/6')

# Note
p_note = doc.add_paragraph('Nota: El cálculo del precio del producto se hizo en base al precio por KLDC (Spolsky, 2007).')
p_note.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# Footnote simulator
doc.add_paragraph()
doc.add_paragraph()
p_foot = doc.add_paragraph('_' * 40)
p_foot2 = doc.add_paragraph()
add_superscript(p_foot2, '', '1')
p_foot2.add_run('MOT Métricas orientadas al tamaño')

doc.add_page_break()

# Table 2
table2 = doc.add_table(rows=5, cols=7)
table2.style = 'Table Grid'

# Header Row
hdr_cells = table2.rows[0].cells
hdr_cells[0].text = 'Proyecto'
hdr_cells[1].text = 'KLDC'
hdr_cells[2].text = 'Esfuerzo(p/m)'
hdr_cells[3].text = 'Costo($us)'
hdr_cells[4].text = 'Tiempo(meses)'
hdr_cells[5].text = 'Errores'
hdr_cells[6].text = 'Defectos'

for cell in hdr_cells:
    for paragraph in cell.paragraphs:
        for run in paragraph.runs:
            run.font.bold = True
    shading_elm = OxmlElement('w:shd')
    shading_elm.set(qn('w:fill'), 'D9D9D9')
    cell._tc.get_or_add_tcPr().append(shading_elm)

# Row 1
row_cells = table2.rows[1].cells
row_cells[0].text = '<Proyecto1>'
row_cells[1].text = '<Kldc1>'
row_cells[2].text = '<Esf1>'
row_cells[3].text = '<costo1>'
row_cells[4].text = '<T1>'
row_cells[5].text = '<Err1>'
row_cells[6].text = '<D1>'

# Row 2
row_cells = table2.rows[2].cells
row_cells[0].text = '<Proyecto2>'
row_cells[1].text = '<Kldc2>'
row_cells[2].text = '<Esf2>'
row_cells[3].text = '<costo1>'
row_cells[4].text = '<T2>'
row_cells[5].text = '<Err2>'
row_cells[6].text = '<D2>'

# Row 3
row_cells = table2.rows[3].cells
row_cells[0].text = '<Proyecto3>'
row_cells[1].text = '<Kldc3>'
row_cells[2].text = '<Esf3>'
row_cells[3].text = '<costo1>'
row_cells[4].text = '<T3>'
row_cells[5].text = '<Err3>'
row_cells[6].text = '<D3>'

# Row 4 (Valor esperado)
row_cells = table2.rows[4].cells
row_cells[0].text = 'Valor esperado'
row_cells[0].paragraphs[0].runs[0].font.bold = True
row_cells[1].text = '<KldcE>'
row_cells[2].text = '<EsfE>'
row_cells[3].text = '<costoE>'
row_cells[4].text = '<TE>'
row_cells[5].text = '<ErrE>'
row_cells[6].text = '<DE>'

# Table caption
p_caption2 = doc.add_paragraph('Tabla 4: MOT histórico')
p_caption2.alignment = WD_ALIGN_PARAGRAPH.CENTER
p_caption2.style.font.italic = True

doc.save('Estimacion_Recursos.docx')
print("Documento guardado exitosamente.")
