# v1.2.2
## 01/01/2027

1. [](#bugfix)
    * A note opens as the same page as any post, with the author, tags and the links to the earlier and the later post. It had its own shorter template
    * The links between posts no longer skip notes
1. [](#improved)
    * A template from a plugin can extend `item.html.twig` and fill its `post_text` block, so it cannot lose the end of a post

# v1.2.1
## 01/01/2027

1. [](#improved)
    * The AI notice comes right after the text, above the tags. Under the tags it read as a comment on them
    * The AI notice has no closing full stop, like other interface text

# v1.2.0
## 01/01/2027

1. [](#new)
    * Photo captions: a `<small>` on the line under a photo shows below it in the post and in the blog list, so a credit stays with its photo
1. [](#improved)
    * A note shows its title in the list and on its own page, in the same size as a post. Without one it was unclear what the entry was
    * The text of a note is the same size as the text of a post. It was larger to make up for the missing title

# v1.1.2
## 12/30/2026

1. [](#bugfix)
    * The block about the author is back for an author without a bio or links. Their posts ended without it, as if nobody had signed them
    * The name and the role stand in the middle of the photo when the block has no other text. They stood a little too high

# v1.1.1
## 12/30/2026

1. [](#improved)
    * The author at the end of a post is a quiet block, with the AI notice right above it and the links to other posts right under it. Two lines and wide gaps used to split the end of a post into three pieces

# v1.1.0
## 12/30/2026

1. [](#new)
    * The blog list reads like a channel: each post shows its first paragraph, without the closing full stop, and a full-width picture instead of a subtitle and a 96x64 thumbnail, so a reader sees what a post is about without opening it
    * Notes: a page with the `note` template shows in the list as its whole text and first photo, without a title, so a few sentences are enough to publish
    * A post ends with links to the earlier and the later post, so a reader does not have to go back to the list
1. [](#improved)
    * Quieter colours: an off-white page `#F8F9FB`, dark grey text, a softer `blue` accent with a matching favicon, and a deep blue dark mode `#0B1120` instead of near-black. Photos are now the brightest thing on the page
    * Links inside text have a thin underline, because the quieter colour alone is easy to miss
    * The blog and its posts are 42.5rem wide, about 70 characters per line, because 50rem was too wide to read comfortably
    * Post titles and headings are smaller and bolder, matching the list, and tags moved to the end of the post, so the text starts higher
    * Tables line up with the text and fill the column, and a date in the first column no longer breaks into three lines on a phone
    * List items have the same spacing whether or not the source has blank lines between them
    * The block about the author shows only when it has a bio, links or a contribution. The byline already has the name, role and photo
    * The AI notice is one quiet line
    * Pictures in posts have the same rounded corners as in the list, and a hairline keeps the edge of very pale photos
    * The header keeps one height while scrolling, the menus fade in, and the footer spark no longer blinks
    * The date, tags, back link and "Read on" are easier to tap on a phone
    * The blog title above the list is there for screen readers only, so the first post starts higher
    * Dates follow the page language and leave out the current year: "December 29", "29 декабря"
    * The interface is translated into Russian, except the footer line
1. [](#bugfix)
    * A link to a heading stops below the sticky header, which used to cover the heading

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
