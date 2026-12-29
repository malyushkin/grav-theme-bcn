# v1.1.0
## 12/29/2026

1. [](#new)
    * The blog list reads like a channel: each post shows its first paragraph, without the closing full stop, and a full-width picture instead of a subtitle and a 96x64 thumbnail, so a reader sees what a post is about without opening it
    * Notes: a page with the `note` template shows in the list as its whole text and first photo, without a title, so a few sentences are enough to publish
    * A post ends with links to the earlier and the later post, so a reader does not have to go back to the list
1. [](#improved)
    * The blog and its posts are 42.5rem wide, about 70 characters per line, because 50rem was too wide to read comfortably. Tables still use 50rem
    * Dark mode sits on a deep blue `#0B1120` instead of near-black, with slightly softer text and lines, so photos and long posts are easier on the eyes
    * Post titles and headings are smaller and bolder, matching the list, and the header above the text is about 70px shorter
    * Pictures in posts have the same rounded corners as in the list, and a hairline keeps the edge of very pale photos
    * A link to a heading stops below the sticky header, which used to cover the heading
    * The blog title above the list is there for screen readers only, so the first post starts higher
    * Dates follow the page language and leave out the current year: "December 29", "29 декабря"
    * The back link and the list's page links are translated into Russian

# v1.0.2
## 12/17/2026

1. [](#improved)
    * The article column is 50rem wide instead of 42rem, so tables and logs such as a museum diary fit without sideways scrolling and the blog reads less narrow

# v1.0.1
## 10/30/2026

1. [](#bugfix)
    * Header menu items sit 1.25rem apart. A Pico override kept them at 0.5rem, so two items such as "Blog Journal" read as one phrase

# v1.0.0
## 10/30/2026

1. [](#new)
    * Formerly `nyc` 4.12.0, renamed and published as a standalone theme
    * Blades CSS 3.0.0 ships in `css/vendor/`, so the theme works when unzipped into any Grav site, with no build step
    * The byline shows an author's photo only from their Grav account; the theme no longer bundles avatar files
