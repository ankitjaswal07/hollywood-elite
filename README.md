# hollywood-elite

Custom WordPress theme project for **HollywoodsEliteEscorts.com** (arena branch `arena/63ab86f1-hollywood-elite`).

| File / folder | Purpose |
|---|---|
| `hollywoods-elite/` | **Deliverable** — complete classic WordPress theme (v1.0.0): homepage, CPTs (`elite_profile`, `elite_location`), `profile_category` taxonomy, 8 page templates, archive/single templates, accessible contact form, SEO-plugin-aware metadata, WCAG-oriented markup, demo content importer, full docs. |
| `hollywoods-elite.zip` | Uploadable build (Appearance → Themes → Add New → Upload). |
| `README.md` (in theme) | Full documentation: install, content creation, templates, SEO guidance, performance/a11y checklists, deployment & rollback, plugin dependencies. |
| `homepage.png` | Design reference (10.9 MB full-page comp) the theme is designed against. |
| `hollywood-elite.zip` | Earlier exploratory attempt — **superseded**, kept only for history. |
| `.scratch/` | Untracked dev tooling (PHP parser lint, sharp image pipeline). |

Design: original implementation inspired only by `homepage.png`. Nothing (code, CSS,
images, text, branding, distinctive components) was copied from lasperfect10s.com.

## Quick start

```bash
# 1. Upload hollywoods-elite.zip via wp-admin: Appearance → Themes → Add New → Upload
# 2. Activate, then Appearance → Hollywood Setup → Import demo content
# 3. Settings → Permalinks → Save Changes
```

Development notes, architecture and the full test checklist live in
[`hollywoods-elite/README.md`](hollywoods-elite/README.md).
