from pathlib import Path
from PIL import Image
from pptx import Presentation
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import MSO_ANCHOR, PP_ALIGN
from pptx.util import Inches, Pt

ROOT = Path(__file__).resolve().parent.parent
ASSETS = ROOT / "docs" / "slides-assets"
OUT = ROOT / "slides.pptx"

# Modern Sunrise Coffee product keynote palette
DARK_BG = RGBColor(0x1A, 0x14, 0x12)
DARK_CARD = RGBColor(0x27, 0x1F, 0x1B)
DARK_BORDER = RGBColor(0x3D, 0x31, 0x2B)
DARK_MUTED = RGBColor(0xD6, 0xCC, 0xC2)
ORANGE_BRIGHT = RGBColor(0xF9, 0x73, 0x16)

BG = RGBColor(0xF8, 0xF9, 0xFA)
INK = RGBColor(0x11, 0x18, 0x27)
MUTED = RGBColor(0x4B, 0x55, 0x63)
LIGHT_MUTED = RGBColor(0x6B, 0x72, 0x80)
CARD = RGBColor(0xFF, 0xFF, 0xFF)
BORDER = RGBColor(0xE5, 0xE7, 0xEB)
ACCENT = RGBColor(0xEA, 0x58, 0x0C)
ACCENT_SOFT = RGBColor(0xFF, 0xED, 0xD5)

GOOGLE_BLUE = RGBColor(0x1A, 0x0D, 0xAB)
GOOGLE_GREY = RGBColor(0x4D, 0x51, 0x56)
GREEN_BG = RGBColor(0xDC, 0xFC, 0xE7)
GREEN_FG = RGBColor(0x15, 0x80, 0x3D)
RED_BG = RGBColor(0xFE, 0xE2, 0xE2)
RED_FG = RGBColor(0xB9, 0x1C, 0x1C)
BLUE_BG = RGBColor(0xDB, 0xEA, 0xFE)
BLUE_FG = RGBColor(0x1D, 0x4E, 0xD8)

CHROME_BG = RGBColor(0xF3, 0xF4, 0xF6)
DOT_RED = RGBColor(0xEF, 0x44, 0x44)
DOT_YELLOW = RGBColor(0xF5, 0x9E, 0x0B)
DOT_GREEN = RGBColor(0x10, 0xB9, 0x81)

FONT_HEADING = "Segoe UI"
FONT_BODY = "Calibri"

TOTAL_SLIDES = 10


def new_deck() -> Presentation:
    prs = Presentation()
    prs.slide_width = Inches(13.333)
    prs.slide_height = Inches(7.5)
    return prs


def add_slide(prs: Presentation, dark: bool = False):
    slide = prs.slides.add_slide(prs.slide_layouts[6])
    fill = slide.background.fill
    fill.solid()
    fill.fore_color.rgb = DARK_BG if dark else BG
    return slide


def set_notes(slide, text: str) -> None:
    slide.notes_slide.notes_text_frame.text = text


def add_rect(
    slide,
    x: float,
    y: float,
    w: float,
    h: float,
    fill_color: RGBColor | None = CARD,
    border_color: RGBColor | None = BORDER,
    border_pt: float = 1.0,
    rounded: bool = True,
    radius: float = 0.04,
):
    shape_type = MSO_SHAPE.ROUNDED_RECTANGLE if rounded else MSO_SHAPE.RECTANGLE
    shape = slide.shapes.add_shape(shape_type, Inches(x), Inches(y), Inches(w), Inches(h))
    if rounded and len(shape.adjustments) > 0:
        shape.adjustments[0] = radius
    if fill_color is not None:
        shape.fill.solid()
        shape.fill.fore_color.rgb = fill_color
    else:
        shape.fill.background()
    if border_color is not None:
        shape.line.color.rgb = border_color
        shape.line.width = Pt(border_pt)
    else:
        shape.line.fill.background()
    return shape


def add_circle(slide, x: float, y: float, d: float, fill_color: RGBColor, text: str = "", text_color: RGBColor = CARD, font_size: int = 12):
    oval = slide.shapes.add_shape(MSO_SHAPE.OVAL, Inches(x), Inches(y), Inches(d), Inches(d))
    oval.fill.solid()
    oval.fill.fore_color.rgb = fill_color
    oval.line.fill.background()
    if text:
        tf = oval.text_frame
        tf.margin_left = tf.margin_right = tf.margin_top = tf.margin_bottom = 0
        tf.vertical_anchor = MSO_ANCHOR.MIDDLE
        p = tf.paragraphs[0]
        p.alignment = PP_ALIGN.CENTER
        r = p.add_run()
        r.text = text
        r.font.name = FONT_HEADING
        r.font.size = Pt(font_size)
        r.font.bold = True
        r.font.color.rgb = text_color
    return oval


def add_line(slide, x: float, y: float, w: float, h: float = 0.012, color: RGBColor = BORDER):
    line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(x), Inches(y), Inches(w), Inches(h))
    line.fill.solid()
    line.fill.fore_color.rgb = color
    line.line.fill.background()
    return line


def add_textbox(
    slide,
    x: float,
    y: float,
    w: float,
    h: float,
    text: str = "",
    font_name: str = FONT_BODY,
    font_size: int = 16,
    bold: bool = False,
    italic: bool = False,
    color: RGBColor = INK,
    align=PP_ALIGN.LEFT,
    valign=MSO_ANCHOR.TOP,
    line_spacing: float = 1.18,
):
    box = slide.shapes.add_textbox(Inches(x), Inches(y), Inches(w), Inches(h))
    tf = box.text_frame
    tf.word_wrap = True
    tf.vertical_anchor = valign
    tf.margin_left = Inches(0.02)
    tf.margin_right = Inches(0.02)
    tf.margin_top = Inches(0.02)
    tf.margin_bottom = Inches(0.02)
    p = tf.paragraphs[0]
    p.alignment = align
    p.line_spacing = line_spacing
    r = p.add_run()
    r.text = text
    r.font.name = font_name
    r.font.size = Pt(font_size)
    r.font.bold = bold
    r.font.italic = italic
    r.font.color.rgb = color
    return box


def add_pill(slide, x: float, y: float, w: float, h: float, text: str, bg_color: RGBColor, fg_color: RGBColor, font_size: int = 11):
    shape = add_rect(slide, x, y, w, h, fill_color=bg_color, border_color=None, rounded=True, radius=0.48)
    tf = shape.text_frame
    tf.margin_left = tf.margin_right = Inches(0.10)
    tf.margin_top = tf.margin_bottom = 0
    tf.vertical_anchor = MSO_ANCHOR.MIDDLE
    p = tf.paragraphs[0]
    p.alignment = PP_ALIGN.CENTER
    r = p.add_run()
    r.text = text
    r.font.name = FONT_HEADING
    r.font.size = Pt(font_size)
    r.font.bold = True
    r.font.color.rgb = fg_color
    return shape


def add_header(slide, eyebrow: str, title: str, subtitle: str):
    add_textbox(slide, 0.85, 0.36, 11.6, 0.24, eyebrow, font_name=FONT_HEADING, font_size=11, bold=True, color=ACCENT)
    add_textbox(slide, 0.85, 0.62, 11.6, 0.58, title, font_name=FONT_HEADING, font_size=28, bold=True, color=INK)
    add_textbox(slide, 0.85, 1.22, 11.6, 0.34, subtitle, font_size=15, color=MUTED)


def add_footer(slide, index: int, dark: bool = False):
    line_col = DARK_BORDER if dark else BORDER
    txt_col = DARK_MUTED if dark else LIGHT_MUTED
    if not dark:
        add_line(slide, 0.85, 6.95, 11.63, 0.01, line_col)
    add_textbox(
        slide, 0.85, 7.03, 8.5, 0.26,
        "SEO Preview  ·  Sunrise Coffee Demo  ·  Team 12",
        font_size=11, color=txt_col
    )
    add_textbox(
        slide, 11.2, 7.03, 1.28, 0.26,
        f"{index:02d} / {TOTAL_SLIDES:02d}",
        font_size=11, color=txt_col, align=PP_ALIGN.RIGHT
    )


def add_serp_card(
    slide,
    x: float,
    y: float,
    w: float,
    h: float,
    site_name: str,
    breadcrumb: str,
    title: str,
    description: str,
):
    add_rect(slide, x, y, w, h, fill_color=CARD, border_color=BORDER, border_pt=1.0, rounded=True, radius=0.05)
    add_circle(slide, x + 0.28, y + 0.26, 0.44, ACCENT_SOFT, "SC", ACCENT, 11)
    add_textbox(slide, x + 0.84, y + 0.24, w - 1.1, 0.22, site_name, font_name=FONT_HEADING, font_size=12, bold=True, color=INK)
    add_textbox(slide, x + 0.84, y + 0.47, w - 1.1, 0.22, breadcrumb, font_size=11, color=GOOGLE_GREY)
    add_textbox(slide, x + 0.28, y + 0.84, w - 0.56, 0.72, title, font_name=FONT_HEADING, font_size=18, bold=False, color=GOOGLE_BLUE, line_spacing=1.18)
    add_textbox(slide, x + 0.28, y + 1.58, w - 0.56, h - 1.80, description, font_size=13, color=GOOGLE_GREY, line_spacing=1.28)


def add_browser_frame(slide, img_path: Path, x: float, y: float, max_w: float, max_h: float, url_label: str = "127.0.0.1:8000"):
    bar_h = 0.28
    with Image.open(img_path) as im:
        iw, ih = im.size
    ratio = min(max_w / iw, (max_h - bar_h) / ih)
    img_w = iw * ratio
    img_h = ih * ratio
    frame_w = img_w + 0.04
    frame_h = img_h + bar_h + 0.04

    add_rect(slide, x, y, frame_w, frame_h, fill_color=CARD, border_color=BORDER, border_pt=1.0, rounded=False)
    add_rect(slide, x + 0.01, y + 0.01, frame_w - 0.02, bar_h, fill_color=CHROME_BG, border_color=None, rounded=False)
    add_circle(slide, x + 0.12, y + 0.09, 0.09, DOT_RED)
    add_circle(slide, x + 0.25, y + 0.09, 0.09, DOT_YELLOW)
    add_circle(slide, x + 0.38, y + 0.09, 0.09, DOT_GREEN)
    add_textbox(slide, x + 0.58, y + 0.04, frame_w - 0.72, 0.20, url_label, font_size=9, color=LIGHT_MUTED)

    slide.shapes.add_picture(str(img_path), Inches(x + 0.02), Inches(y + bar_h + 0.01), width=Inches(img_w), height=Inches(img_h))
    return frame_w, frame_h


def build():
    prs = new_deck()

    # ------------------------------------------------------------------
    # SLIDE 1: Dark Hero Cover
    # ------------------------------------------------------------------
    s1 = add_slide(prs, dark=True)
    add_textbox(
        s1, 0.85, 0.78, 11.6, 0.30,
        "WEB AND CLOUD TECHNOLOGY PART II  ·  FACULTY OF ENGINEERING, RUPP",
        font_name=FONT_HEADING, font_size=12, bold=True, color=ORANGE_BRIGHT
    )
    add_textbox(
        s1, 0.85, 1.48, 6.1, 1.05,
        "SEO Preview",
        font_name=FONT_HEADING, font_size=54, bold=True, color=CARD
    )
    add_textbox(
        s1, 0.85, 2.66, 5.9, 0.92,
        "Create website pages and see how they look on Google — before you publish.",
        font_size=21, color=DARK_MUTED, line_spacing=1.28
    )
    add_line(s1, 0.85, 3.88, 5.4, 0.015, DARK_BORDER)
    add_textbox(
        s1, 0.85, 4.18, 5.9, 0.30,
        "Topic #8  ·  Team 12  (shared with Teams 8 & 14)",
        font_name=FONT_HEADING, font_size=14, bold=True, color=ORANGE_BRIGHT
    )
    add_textbox(s1, 0.85, 4.56, 5.9, 0.30, "Instructor: Touch Nguonchhay", font_size=14, color=CARD)
    add_textbox(s1, 0.85, 4.92, 5.9, 0.30, "Members: [Add your team member names]", font_size=14, color=DARK_MUTED)

    add_pill(s1, 7.20, 1.85, 2.25, 0.30, "Live Google Preview", ACCENT_SOFT, ACCENT, 11)
    add_serp_card(
        s1, 7.20, 2.28, 5.28, 2.75,
        site_name="Sunrise Coffee",
        breadcrumb="sunrisecoffee.example › about-us",
        title="About Sunrise Coffee — Roasted Fresh Since 2019",
        description="Meet the team behind Sunrise Coffee and learn how we roast fresh Cambodian coffee every morning in Phnom Penh.",
    )
    add_textbox(
        s1, 7.20, 5.18, 5.28, 0.30,
        "Demo business: Sunrise Coffee — dynamic pages & live search preview",
        font_size=12, color=DARK_MUTED
    )
    add_footer(s1, 1, dark=True)
    set_notes(s1, "Welcome everyone. Today Team 12 presents SEO Preview — a simple tool built around a coffee shop demo ('Sunrise Coffee') that lets you create web pages and see exactly how they will appear on Google before publishing.")

    # ------------------------------------------------------------------
    # SLIDE 2: The Problem
    # ------------------------------------------------------------------
    s2 = add_slide(prs)
    add_header(
        s2,
        "THE PROBLEM",
        "Great pages can still lose clicks on Google",
        "When search titles and summaries are missing, Google grabs random text from your page."
    )
    add_rect(s2, 0.85, 1.92, 5.55, 3.30, fill_color=CARD, border_color=BORDER, rounded=True)
    add_textbox(s2, 1.15, 2.18, 4.95, 0.34, "Why this happens", font_name=FONT_HEADING, font_size=18, bold=True, color=INK)
    add_textbox(
        s2, 1.15, 2.65, 4.95, 2.30,
        "Sunrise Coffee has real drinks, prices, and a story. But on Google, shoppers only see 3 short lines before deciding where to click.\n\nIf the author does not write a clear headline and summary, Google pulls messy fragments like navigation buttons, dates, and raw prices.",
        font_size=15, color=MUTED, line_spacing=1.35
    )

    add_pill(s2, 6.75, 1.92, 2.35, 0.32, "Without SEO Preview", RED_BG, RED_FG, 11)
    add_serp_card(
        s2, 6.75, 2.38, 5.73, 2.84,
        site_name="Sunrise Coffee",
        breadcrumb="sunrisecoffee.example › our-menu",
        title="Sunrise Coffee — Our Menu",
        description="← Back to home Our Menu Last updated December 11, 2026 Espresso — 2.00 USD Americano — 2.25 USD Iced Latte — 2.75 USD Khmer Coffee...",
    )

    add_rect(s2, 0.85, 5.58, 11.63, 0.82, fill_color=RED_BG, border_color=None, rounded=True)
    add_textbox(
        s2, 1.15, 5.66, 11.03, 0.66,
        "Customers skip search results that look messy or unclear — even when the website itself is great.",
        font_name=FONT_HEADING, font_size=16, bold=True, color=RED_FG, valign=MSO_ANCHOR.MIDDLE, align=PP_ALIGN.CENTER
    )
    add_footer(s2, 2)
    set_notes(s2, "Start with the problem everyone understands: when you search on Google, you only see 3 lines. If a business forgets to set a proper title and description, Google guesses from page fragments, making a great page look messy.")

    # ------------------------------------------------------------------
    # SLIDE 3: Learn Google Search in 30 Seconds
    # ------------------------------------------------------------------
    s3 = add_slide(prs)
    add_header(
        s3,
        "GOOGLE SEARCH BASICS",
        "The 3 lines every visitor reads first",
        "Understanding these three parts makes any website easier to find and click."
    )
    parts = [
        ("1", "Headline", "The clickable blue title. Keep it under ~60 characters so nothing gets cut off."),
        ("2", "Page Link", "The clean web address shown as a breadcrumb so visitors know where they are going."),
        ("3", "Short Summary", "The grey description below. Around ~160 characters invites people to click."),
    ]
    py = 1.92
    for num, heading, desc in parts:
        add_rect(s3, 0.85, py, 5.35, 1.32, fill_color=CARD, border_color=BORDER, rounded=True)
        add_circle(s3, 1.10, py + 0.36, 0.54, ACCENT_SOFT, num, ACCENT, 16)
        add_textbox(s3, 1.82, py + 0.20, 4.18, 0.32, heading, font_name=FONT_HEADING, font_size=17, bold=True, color=INK)
        add_textbox(s3, 1.82, py + 0.55, 4.18, 0.65, desc, font_size=13, color=MUTED, line_spacing=1.22)
        py += 1.48

    add_pill(s3, 6.55, 1.92, 2.25, 0.32, "With SEO Preview", GREEN_BG, GREEN_FG, 11)
    add_serp_card(
        s3, 6.55, 2.38, 5.93, 3.05,
        site_name="Sunrise Coffee",
        breadcrumb="sunrisecoffee.example › about-us",
        title="About Sunrise Coffee — Roasted Fresh Since 2019",
        description="Meet the team behind Sunrise Coffee and learn how we roast fresh Cambodian coffee every morning in Phnom Penh.",
    )
    add_rect(s3, 6.55, 5.62, 5.93, 0.72, fill_color=GREEN_BG, border_color=None, rounded=True)
    add_textbox(
        s3, 6.80, 5.68, 5.43, 0.60,
        "Clear, inviting, and complete — zero guesswork.",
        font_name=FONT_HEADING, font_size=14, bold=True, color=GREEN_FG, valign=MSO_ANCHOR.MIDDLE, align=PP_ALIGN.CENTER
    )
    add_footer(s3, 3)
    set_notes(s3, "Teach the audience the 3 parts of a Google snippet in 30 seconds: Headline (~60 chars), Page Link, and Short Summary (~160 chars).")

    # ------------------------------------------------------------------
    # SLIDE 4: Meet the Product (Public Homepage + 3 Pillars)
    # ------------------------------------------------------------------
    s4 = add_slide(prs)
    add_header(
        s4,
        "OUR SOLUTION",
        "One simple tool to build pages & preview search",
        "We built a live website manager for Sunrise Coffee with a built-in Google Search Preview."
    )
    add_browser_frame(s4, ASSETS / "public-home.png", 0.85, 1.88, 7.15, 4.75, "http://127.0.0.1:8000")

    pillars = [
        ("1", "Create Pages Easily", "Add new pages for your business anytime without touching any code.", ACCENT_SOFT, ACCENT),
        ("2", "Preview Live on Google", "Watch your search result update word-for-word as you type.", BLUE_BG, BLUE_FG),
        ("3", "Publish with Confidence", "Keep drafts private while editing; publish live in one click.", GREEN_BG, GREEN_FG),
    ]
    ry = 1.88
    for num, ptitle, pdesc, cbg, cfg in pillars:
        add_rect(s4, 8.28, ry, 4.20, 1.44, fill_color=CARD, border_color=BORDER, rounded=True)
        add_circle(s4, 8.52, ry + 0.42, 0.50, cbg, num, cfg, 15)
        add_textbox(s4, 9.18, ry + 0.24, 3.12, 0.30, ptitle, font_name=FONT_HEADING, font_size=16, bold=True, color=INK)
        add_textbox(s4, 9.18, ry + 0.58, 3.12, 0.72, pdesc, font_size=13, color=MUTED, line_spacing=1.22)
        ry += 1.60

    add_footer(s4, 4)
    set_notes(s4, "Introduce our product: the Sunrise Coffee site on the left shows all published pages, powered by a simple admin tool with three promises — easy page creation, live Google preview, and safe draft publishing.")

    # ------------------------------------------------------------------
    # SLIDE 5: Step 1 — Manage Pages Dashboard
    # ------------------------------------------------------------------
    s5 = add_slide(prs)
    add_header(
        s5,
        "STEP 1 · ORGANIZE PAGES",
        "Manage all your pages from one clean dashboard",
        "Every page — published or draft — stays organized in one place."
    )
    add_browser_frame(s5, ASSETS / "admin-pages.png", 0.85, 1.88, 7.25, 4.75, "http://127.0.0.1:8000/admin/pages")

    dash_points = [
        ("See everything at a glance", "Check each page's title, link, and Published or Draft status immediately."),
        ("View or edit in one click", "Open any published page live on the site or jump back in to update text anytime."),
        ("Add new pages in seconds", "Click \"+ New page\" to open the editor with the live Google preview."),
    ]
    dy = 1.88
    for dtitle, ddesc in dash_points:
        add_rect(s5, 8.38, dy, 4.10, 1.44, fill_color=CARD, border_color=BORDER, rounded=True)
        add_textbox(s5, 8.62, dy + 0.22, 3.62, 0.30, dtitle, font_name=FONT_HEADING, font_size=16, bold=True, color=ACCENT)
        add_textbox(s5, 8.62, dy + 0.58, 3.62, 0.72, ddesc, font_size=13, color=MUTED, line_spacing=1.24)
        dy += 1.60

    add_footer(s5, 5)
    set_notes(s5, "Show Step 1 of using the product: the Pages dashboard. Notice how clear Published vs Draft badges are, and how easy it is to View, Edit, or add a New Page.")

    # ------------------------------------------------------------------
    # SLIDE 6: Step 2 — Write & See Google Live
    # ------------------------------------------------------------------
    s6 = add_slide(prs)
    add_header(
        s6,
        "STEP 2 · LIVE SEO PREVIEW",
        "Write on the left. See Google on the right.",
        "As you type your title, link, or summary, the search preview updates in real time."
    )
    editor_steps = [
        ("1. Type", "Write your Page Title, story, and optional search headline & summary."),
        ("2. Preview", "Watch the Google card update instantly — switch between Desktop and Mobile views."),
        ("3. Save", "Publish straight to the website or save as a private draft."),
    ]
    ey = 1.88
    for etitle, edesc in editor_steps:
        add_rect(s6, 0.85, ey, 4.05, 1.44, fill_color=CARD, border_color=BORDER, rounded=True)
        add_textbox(s6, 1.10, ey + 0.22, 3.55, 0.30, etitle, font_name=FONT_HEADING, font_size=17, bold=True, color=ACCENT)
        add_textbox(s6, 1.10, ey + 0.58, 3.55, 0.72, edesc, font_size=14, color=INK, line_spacing=1.24)
        ey += 1.60

    add_browser_frame(s6, ASSETS / "admin-seo-preview.png", 5.20, 1.88, 7.28, 4.78, "http://127.0.0.1:8000/admin/pages/create")
    add_footer(s6, 6)
    set_notes(s6, "This is the heart of our project: write on the left, see the live Google preview on the right. Mention the Desktop and Mobile toggle so admins can check both screen sizes.")

    # ------------------------------------------------------------------
    # SLIDE 7: Smart Length Guide
    # ------------------------------------------------------------------
    s7 = add_slide(prs)
    add_header(
        s7,
        "SMART LENGTH GUIDE",
        "Instant warnings before Google cuts you off",
        "Built-in counters turn red when text goes too long and preview the exact cut-off."
    )
    add_browser_frame(s7, ASSETS / "admin-seo-preview-over.png", 0.85, 1.88, 7.28, 4.78, "http://127.0.0.1:8000/admin/pages/create")

    # Right: Two clear comparison cards
    add_rect(s7, 8.40, 1.88, 4.08, 2.24, fill_color=CARD, border_color=BORDER, rounded=True)
    add_pill(s7, 8.64, 2.10, 2.20, 0.30, "Too Long: 75 / 60 · 221 / 160", RED_BG, RED_FG, 10)
    add_textbox(s7, 8.64, 2.52, 3.60, 0.32, "Red warning & cut-off", font_name=FONT_HEADING, font_size=16, bold=True, color=INK)
    add_textbox(
        s7, 8.64, 2.90, 3.60, 1.05,
        "Counters turn red and the preview cuts extra words with “…”, showing you right away what shoppers will miss.",
        font_size=13, color=MUTED, line_spacing=1.28
    )

    add_rect(s7, 8.40, 4.34, 4.08, 2.24, fill_color=CARD, border_color=BORDER, rounded=True)
    add_pill(s7, 8.64, 4.56, 2.00, 0.30, "Just Right: ≤ 60 · ≤ 160", GREEN_BG, GREEN_FG, 10)
    add_textbox(s7, 8.64, 4.98, 3.60, 0.32, "Green status & full text", font_name=FONT_HEADING, font_size=16, bold=True, color=INK)
    add_textbox(
        s7, 8.64, 5.36, 3.60, 1.05,
        "Stay within 60 characters for the title and 160 for the description so every word shows cleanly.",
        font_size=13, color=MUTED, line_spacing=1.28
    )

    add_footer(s7, 7)
    set_notes(s7, "Show how easy it is to learn good SEO habits with this tool: if you write 75 characters for a title or 221 for a summary, the counter turns red and the preview shows the '...' cut-off immediately.")

    # ------------------------------------------------------------------
    # SLIDE 8: From Website Page to Google Result
    # ------------------------------------------------------------------
    s8 = add_slide(prs)
    add_header(
        s8,
        "LIVE RESULT",
        "One page. Great for visitors and Google.",
        "Saving the form updates both the public webpage and the search listing together."
    )
    add_pill(s8, 0.85, 1.88, 2.50, 0.30, "What visitors read on your site", ACCENT_SOFT, ACCENT, 11)
    add_browser_frame(s8, ASSETS / "public-about.png", 0.85, 2.28, 5.65, 3.90, "http://127.0.0.1:8000/about-us")

    arr = s8.shapes.add_shape(MSO_SHAPE.RIGHT_ARROW, Inches(6.72), Inches(3.85), Inches(0.48), Inches(0.36))
    arr.fill.solid()
    arr.fill.fore_color.rgb = ACCENT
    arr.line.fill.background()

    add_pill(s8, 7.42, 1.88, 2.55, 0.30, "What shoppers see on Google", GREEN_BG, GREEN_FG, 11)
    add_serp_card(
        s8, 7.42, 2.28, 5.06, 2.65,
        site_name="Sunrise Coffee",
        breadcrumb="127.0.0.1:8000 › about-us",
        title="About Sunrise Coffee — Roasted Fresh Since 2019",
        description="Meet the team behind Sunrise Coffee and learn how we roast fresh Cambodian coffee every morning in Phnom Penh.",
    )

    add_rect(s8, 7.42, 5.12, 5.06, 1.06, fill_color=CARD, border_color=BORDER, rounded=True)
    add_textbox(s8, 7.66, 5.26, 4.58, 0.28, "Private Drafts Stay Hidden", font_name=FONT_HEADING, font_size=14, bold=True, color=ACCENT)
    add_textbox(
        s8, 7.66, 5.56, 4.58, 0.52,
        "Unfinished pages cannot be opened by visitors and never appear in search results until published.",
        font_size=12, color=MUTED, line_spacing=1.2
    )
    add_footer(s8, 8)
    set_notes(s8, "Connect the two sides visually: on the left is the actual 'About Us' page visitors read; on the right is the clean Google listing created from the exact same page.")

    # ------------------------------------------------------------------
    # SLIDE 9: Smart Extras Built In
    # ------------------------------------------------------------------
    s9 = add_slide(prs)
    add_header(
        s9,
        "BUILT FOR REAL USE",
        "Smart extras that save time and grow with you",
        "Thoughtful touches keep your site clean even when you are in a hurry."
    )
    extras = [
        (
            "1",
            "Smart Auto-Fill",
            "No blank search snippets",
            "Leave the page link or summary empty and the system automatically creates a clean web link from the title and a summary from your content.",
            ACCENT_SOFT,
            ACCENT,
        ),
        (
            "2",
            "Search-Engine Ready",
            "Automatic site directory",
            "Every published page is added automatically to the site's directory so Google can discover new pages right away — while drafts stay private.",
            GREEN_BG,
            GREEN_FG,
        ),
        (
            "3",
            "App-Ready Sharing",
            "Secure RESTful API",
            "A mobile app or partner website can read published pages anytime, while creating or editing pages is protected with secure login tokens.",
            BLUE_BG,
            BLUE_FG,
        ),
    ]
    ex = 0.85
    for num, etitle, esub, edesc, cbg, cfg in extras:
        add_rect(s9, ex, 1.98, 3.66, 4.38, fill_color=CARD, border_color=BORDER, rounded=True)
        add_circle(s9, ex + 0.28, 2.26, 0.62, cbg, num, cfg, 18)
        add_textbox(s9, ex + 0.28, 3.08, 3.10, 0.36, etitle, font_name=FONT_HEADING, font_size=19, bold=True, color=INK)
        add_textbox(s9, ex + 0.28, 3.46, 3.10, 0.28, esub, font_name=FONT_HEADING, font_size=12, bold=True, color=cfg)
        add_line(s9, ex + 0.28, 3.86, 3.10, 0.01, BORDER)
        add_textbox(s9, ex + 0.28, 4.06, 3.10, 1.95, edesc, font_size=14, color=MUTED, line_spacing=1.34)
        ex += 3.98

    add_footer(s9, 9)
    set_notes(s9, "Highlight three helpful extras without getting technical: smart auto-fill when fields are left blank, automatic search-engine discovery, and secure app sharing when the business grows.")

    # ------------------------------------------------------------------
    # SLIDE 10: Dark Closing — Live Demo & Q&A
    # ------------------------------------------------------------------
    s10 = add_slide(prs, dark=True)
    add_textbox(
        s10, 0.85, 0.82, 11.6, 0.30,
        "THANK YOU FOR LISTENING",
        font_name=FONT_HEADING, font_size=12, bold=True, color=ORANGE_BRIGHT
    )
    add_textbox(
        s10, 0.85, 1.32, 11.6, 0.90,
        "Let's See It Live",
        font_name=FONT_HEADING, font_size=48, bold=True, color=CARD
    )
    add_textbox(
        s10, 0.85, 2.28, 11.6, 0.45,
        "Questions & Discussion  ·  Live Website Walkthrough",
        font_size=20, color=DARK_MUTED
    )

    demo_pills = [
        ("1. Browse Website", "Open Sunrise Coffee pages"),
        ("2. Write & Preview Live", "Watch Google card update as you type"),
        ("3. Publish & Check", "See live page & length warnings"),
    ]
    px = 0.85
    for idx, (dtitle, ddesc) in enumerate(demo_pills):
        add_rect(s10, px, 3.12, 3.55, 1.30, fill_color=DARK_CARD, border_color=DARK_BORDER, rounded=True)
        add_textbox(s10, px + 0.24, 3.32, 3.07, 0.32, dtitle, font_name=FONT_HEADING, font_size=16, bold=True, color=ORANGE_BRIGHT)
        add_textbox(s10, px + 0.24, 3.72, 3.07, 0.52, ddesc, font_size=13, color=DARK_MUTED, line_spacing=1.2)
        if idx < 2:
            arr = s10.shapes.add_shape(MSO_SHAPE.RIGHT_ARROW, Inches(px + 3.66), Inches(3.64), Inches(0.28), Inches(0.24))
            arr.fill.solid()
            arr.fill.fore_color.rgb = ORANGE_BRIGHT
            arr.line.fill.background()
        px += 4.04

    add_rect(s10, 0.85, 4.92, 6.20, 1.48, fill_color=DARK_CARD, border_color=DARK_BORDER, rounded=True)
    add_textbox(s10, 1.12, 5.10, 5.66, 0.26, "LIVE DEMO ACCESS", font_name=FONT_HEADING, font_size=11, bold=True, color=ORANGE_BRIGHT)
    add_textbox(
        s10, 1.12, 5.42, 5.66, 0.82,
        "Website:  http://127.0.0.1:8000\nAdmin Login:  admin@example.com  /  password",
        font_size=15, color=CARD, line_spacing=1.35
    )

    add_rect(s10, 7.30, 4.92, 5.18, 1.48, fill_color=DARK_CARD, border_color=DARK_BORDER, rounded=True)
    add_textbox(s10, 7.56, 5.10, 4.66, 0.26, "COURSE DETAILS", font_name=FONT_HEADING, font_size=11, bold=True, color=ORANGE_BRIGHT)
    add_textbox(
        s10, 7.56, 5.42, 4.66, 0.82,
        "Team 12  ·  Topic #8: SEO Preview\nInstructor: Touch Nguonchhay  ·  RUPP",
        font_size=15, color=DARK_MUTED, line_spacing=1.35
    )

    add_footer(s10, 10, dark=True)
    set_notes(s10, "Invite questions and begin the live demo using the three simple steps shown on screen.")

    prs.save(str(OUT))
    print(f"Saved {OUT} with {len(prs.slides)} slides.")


if __name__ == "__main__":
    build()
