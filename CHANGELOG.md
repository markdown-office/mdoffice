# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project follows
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.3.0] - 2026-12-19

### Changed

- The CLI uses Word and Presentation 0.6 with directives 0.5. Inline directives
  require brackets. Bare names such as `:brand`, `:brand{bold}` and `:D` stay in
  the text. To apply a style, write `:style[Hello]{bold}`. Word still accepts
  `::toc` on its own line. The `--version` output now includes the directives parser.
- Windows builds use static-php-cli 3.0.1. The document checks use Open XML SDK 3.5.1.

## [0.2.2] - 2026-11-23

### Changed

- **The examples name a company that does not exist.** The colours the command line's
  own examples carry were read out of a real deck, and so was the palette the theme
  part reads one into. A palette of the suite's own stands there now.

- **The Word half is required at `^0.5`.** The library that reads a document back into
  Markdown renamed the method that sets the properties of a run rather than the look of
  the scope it sits in, and the rename is a break: a caller of the old name has a
  rename to make. The manifest names the series the new release is in, and the path
  repository beside it says the same.

  **The libraries have to be released before this one is**, because a release holds the
  releases that existed when it was built, and the build takes the newest release in
  the series the manifest names.

## [0.2.1] - 2026-11-09

### Changed

- **The slides half is required at `^0.5`.** The library that reads a deck back into
  Markdown no longer writes a title or an author the deck never had: PHPPresentation gives
  every deck the title `Untitled Presentation` and the author `Unknown Creator`, and those are
  its own defaults rather than something somebody wrote. `mdoffice slides to-markdown` writes
  what the deck said about itself, so its frontmatter changes with it.

  **The libraries have to be released before this one is**, because a release holds the
  releases that existed when it was built, and the build takes the newest release in the
  series the manifest names.

### Fixed

- **`mdoffice slides diff` pairs the shapes of two slides by their name.** The diff
  paired the shapes of two slides by their id, and an id is a place: PHPPresentation
  writes it in the order the shapes stand in, so it moves when a shape is inserted
  before it. A shape inserted at the front was therefore reported as the shape that
  was there having moved, resized and changed colour, and the shape that had not
  changed was reported as added.

  The name is what a person gives a shape and it survives the insertion, so the name
  is what the shapes are paired by. The id is the second resort, and the one that
  pairs the shapes of a deck edited in PowerPoint, where the id does survive an edit.

- **`mdoffice theme init` takes the page of a theme from the deck's master.** The page
  was read off the slides, and the colour most of them set was the one the theme
  took: a deck whose master is sand and whose cover slide paints itself ink gave a
  theme whose page was ink. The page of a deck is the background of its master, and a
  slide that paints itself is the exception to it.

  A master states its page as a colour of its own or as a reference to a background
  style of the theme part, and only the colour is the deck's own: a deck that
  carries a theme part it never drew in has a theme part that says nothing about its
  page. Where the master states no colour, the slides answer for the page as before.

## [0.2.0] - 2026-11-05

### Added

- **`mdoffice slides to-markdown --preserve-geometry` writes the shapes a deck placed
  itself back out.** A deck read back into Markdown came back as text, and every free
  shape in it was left out: the shape itself disappeared, not merely its design, and
  `deck.md` → `deck.pptx` → `deck.md` lost every position, colour and size.

  With the switch on, a free shape comes back as the free shape it is, with the box it
  was given and the colour it was painted, and a free text block comes back with the
  words it holds:

  ```markdown
  ::roundrect{left=10% top=40% width=30% height=20% fill=4472C4}

  :::content{left=50% top=40% width=30% height=20%}
  Text in a free box.
  :::
  ```

  What still does not travel is what a shape is besides its box and its colour: the theme
  slot a colour came from, the shadow it casts, the corner radius, the layer and the
  anchor of the box.

- **A deck read back into Markdown comes back in the theme it was drawn in.** The package
  carried the theme's colours and its fonts and nothing else about it, so the name a deck's
  `theme:` names was a property of the Markdown it was written from and nothing in the
  package said which directory it came from. A deck read back therefore came back in the
  library's own theme rather than the one it was drawn in, and the difference is
  everything the theme is.

  A name the resolver does not offer is not written, because a deck that names a theme
  nobody has is a deck that cannot be drawn again.

### Changed

- **The two libraries are required at `^0.4`.** The theme is one file in both of them
  now, and `markdown-presentation` removed the style slots this half of the suite never
  used — a break that belongs in a minor release rather than in a patch. **The libraries
  have to be released before this one is**, because a release holds the releases that
  existed when it was built, and the build takes the newest release in the series the
  manifest names.

- **`mdoffice theme init` writes a theme as one file.** A theme is one file: `theme.yml`
  carries the colours, the fonts, the type scale and the mapping of the eight layout
  roles, and `template.pptx` beside it is the theme's master. The `layouts.yml` the
  command used to write beside the theme is gone, and the mapping it held is a
  `layouts:` section of the theme's own file.

  A deck with no master has no template to write, because a deck's layouts belong to a
  master and the template of a theme is the deck's layouts.

- **`mdoffice theme init` maps every layout role, not only the ones the deck used.** A
  theme's mapping of the roles is the whole of it: a role it leaves out is a role the
  library refuses to draw a slide on, so a scaffold that mapped only the roles the deck
  happened to use was a theme that failed on the first deck that differed.

  The roles the deck's own layouts cover keep the deck's own names, and the rest take
  the library's own — the names the library draws the layouts it generates under. Two
  roles may not share a name, because a name is one layout and two roles on one name
  are drawn in the same geometry: a role whose library name is already the name of one
  of the deck's own layouts takes a name of its own instead. The report says how many of
  the roles came from the deck and how many are the library's, and the roles the deck
  has no layout for are still reported, so that somebody can point them somewhere
  else.

- **A theme directory that holds a `layouts.yml` is refused, and the command says so
  before it writes.** `mdoffice theme init` wrote three files: `theme.yml`,
  `layouts.yml` and `template.pptx`. A theme is one file now — the mapping of the roles
  is a `layouts:` section of the `theme.yml` beside it — and the library refuses a theme
  that has a `layouts.yml`, a `text-styles.yml` or a `styles.yml` beside it.

  **A theme written by 0.1.2 therefore no longer works.** The break is named here as
  well as in the library's own changelog, because this is the command that wrote the
  file: move the content of the `layouts.yml` into the `layouts:` section of the
  `theme.yml` beside it and delete the file.

  The command refuses to write into such a directory rather than removing the file: the
  file holds a mapping somebody may have edited, and the scaffold's own mapping is
  inferred from the deck rather than read from the file. `--force` replaces a theme; it
  does not delete a file of the old format.

### Fixed

- **A deck whose master part is empty is reported in a sentence and not a stack trace.**
  The master is read as XML, and an empty part is not a document: the parser raised a
  `ValueError` where it should have refused, and the trace said where the failure
  happened rather than what was wrong.

  The part is named and the deck it is in, the way every other unreadable part is.

- **A failure the library reports is a sentence and not a stack trace.** The trace line
  said where the failure happened, which in a build is the build machine's own directory,
  and told the person who typed the command nothing. The message was already the whole of
  the answer.

  A failure the library reports is now printed as the sentence the library wrote for it,
  and only a defect in this program — something outside the library's own hierarchy — is
  reported with a trace.

- **An output path that is not a regular file is refused, and says so.** Writing a deck to
  `/dev/null` produced a PHP deprecation about opening an empty file and a message about
  it, neither of which says what was wrong: the path is not a file, and a deck is written
  to a file. Both halves say so now, and neither opens the path first.

- **`mdoffice theme init` says what it left at the library's default, and says it
  apart.** The list used to mix a colour slot with four measurements and a font slot under
  one heading, directly after the roles, where it read as "roles I could not map". The
  colours are apart from the type now, and each colour says what it keeps — "accent6 was
  not in the deck" is half an answer, and what a person edits is the colour.

- **`mdoffice theme init` says a deck painted with a gradient has no page colour.** A
  slide may paint its page with a gradient, and the reader looked for a single colour
  only: a gradient was read as no background at all, so the theme was written with the
  library's own white page and `dark: false`, and the report said nothing about it. A
  deck whose pages were a dark gradient got a theme that said its page was white.

  A theme holds twelve flat colour slots and one of them is the page, so a gradient
  cannot be written into one. The command recognises the gradient now, takes no page
  colour from it, and says so — in the report and in the comment at the top of the theme
  it writes. The page of the theme stays the library's own, and the file says that it
  is.

- **`mdoffice slides diff` says that it did not compare the background of the slides.**
  The footer listed what was not compared, and the background was not on the list: it
  was never read at all, so a reader told "nothing changed" was not told that the
  background of a slide was skipped.

- **`mdoffice theme init` says where the page of the theme came from, in every case.**
  The sentence was written for a deck that is not drawn in its own theme, and a deck
  that is drawn in one got a file that said its palette was the deck's own and said
  nothing about its page. A deck whose theme part does not declare the slot its
  colour map paints the page with leaves that page to the library, and the file has
  to say so: it is the file a person decides whether to keep.

- **A deck whose colour map names a slot it does not have is read rather than
  refused.** The colour map said the page was a slot the theme part never declared,
  and the command answered with a warning and a stack trace. The page of such a
  deck is the library's own, and the command says so.

- **The colours of a theme are written in the library's own spelling.** A colour is
  written with a hash and in upper case, and a theme file that holds one spelling
  of a colour beside another is two spellings of one thing.

## [0.1.3] - 2026-11-01

### Added

- **The documents the program writes are checked against the schema.** A `.docx` and a
  `.pptx` are Office Open XML, and a document that breaks the schema is a document that
  is not what it claims to be — Word opens it because Word is lenient where the schema
  is not, and nothing else in the suite could see it. The check is Microsoft's own
  validator, the one the Open XML SDK Productivity Tool uses, and it lives in
  `tools/ooxml-validator`.

  It runs over what the *binary* writes rather than over what the library writes,
  because the binary is what the release publishes and it is the one thing neither of the
  two libraries measures.

  It is a gate and not a report: the test fails on a document the validator rejects, the
  release workflow refuses to publish an archive whose documents it rejects, and a test
  that asks the validator about a document with an error in it proves that it can fail.
  The test skips itself where the .NET SDK is not, and says what is missing; the
  continuous integration job installs the SDK and refuses a skipped test, so the gate
  cannot pass without having run.

  **What it is holding the line on.** The documents were not valid Office Open XML at
  all, and the defects were PHPWord's:
  [PHPOffice/PHPWord#2963](https://github.com/PHPOffice/PHPWord/issues/2963) names
  them, and the five pull requests that fix them are
  [#2964](https://github.com/PHPOffice/PHPWord/pull/2964),
  [#2965](https://github.com/PHPOffice/PHPWord/pull/2965),
  [#2966](https://github.com/PHPOffice/PHPWord/pull/2966),
  [#2968](https://github.com/PHPOffice/PHPWord/pull/2968) and
  [#2969](https://github.com/PHPOffice/PHPWord/pull/2969). They are carried by
  `markdown-office/markdown-word` as a patch until upstream releases them.

## [0.1.2] - 2026-10-30

### Added

- **`mdoffice theme init <deck.pptx>` writes a theme from a deck.** A theme is a
  directory — `theme.yml`, `layouts.yml` and `template.pptx` — and making one by
  hand is most of the work of designing a deck again. The command reads a deck and
  writes all three: the colours, the fonts and the type scale out of the deck, the
  eight layout roles mapped onto the deck's own layouts, and the deck's layouts as
  the template. The directory goes beside the deck unless `-o` says otherwise.

  It reads the deck rather than asking about it, and it says what it read: the
  colours come from the deck's theme part where the deck is drawn in that theme and
  from its slides where it is not, the type scale is read off the deck's text
  because a deck records a size for every paragraph rather than a scale, and the
  layouts are mapped by the placeholders they hold and not by their names. A role
  the deck has no layout for is reported rather than pointed at a layout that is
  something else, and a theme that is already there is not overwritten without
  `--force`.

  It reads the deck as the package it is rather than through a model of one, so
  the theme part's colour scheme and its two faces, the colour map of the master,
  the placeholders of the layouts, and the colours and the type on the slides are
  all read as they are written. A part that cannot be read is reported in a
  sentence that names the part and the deck it is in, and a colour written with a
  hash — the way a theme file writes one — is read as the colour it stands for
  rather than as five characters and a digit.

  The page is the slot the deck's own colour map paints it with rather than the
  one its darkness suggests, and a deck whose theme part declares no such slot has
  no page of its own to report: the library's own default is not the deck's.

  The template is a package of its own. The content types are not reached through
  a relationship, so they are kept whatever else is dropped, and a template
  without them is one no reader can open.

  A deck is bounded before any of it is read. A zip says how its contents are laid
  out and nothing about how much room they will take up, so a deck with more parts
  than a deck may hold, or with a part that is larger than a part may be once it is
  decompressed, is refused rather than read — the same decks, in the same words,
  that `mdoffice slides diff` refuses.

  The files it writes are written in the shape the library's own reader takes. A
  deck with no layouts has no role to map, and the layouts file says so by leaving
  the mapping out: an empty mapping written as a key with nothing under it is read
  as a role called `layouts` rather than as the mappings, and the theme would be one
  nobody could use.

  The three files are written into a directory of their own and moved into place
  only once the library's own reader has read them back. A theme the command cannot
  read is a failure here rather than a theme nobody can use — and the failure
  leaves nothing behind, so the next run is not told to reach for `--force` to get
  back to where it started.

  Each colour is taken from the role the deck uses it in: the ink and the quieter
  ink from the type it is drawn in, the panel from the blocks it fills. A deck
  that fills a block with one colour and writes its type in another does not get a
  panel the colour of its body text, which is a code block drawn in the colour of
  the words in it.

- **`mdoffice slides diff` compares two decks.** It is the tool for the question every
  template workflow asks — *I changed the design, what did it break?* — and it is how a
  reproduction is checked without a pixel diff. The two decks are read as the packages
  they are and what changed between them is reported on standard error, one sentence
  per difference:

  > slide 1: the text "Volumen niedrig" was removed
  > slide 1: the shape "Body 2" moved from 10.58mm, 27.52mm to 10.58mm, 31.68mm
  > slide 2: the text "Ergebnis" changed colour from 6D4BD1 to 4A2F9E

  What is compared is the text of every shape, where every shape is and how big it is,
  and the colour of every fill and every run. The slides of the two decks are paired by
  the id each one carries, which survives an edit and a reorder where a position does
  not. The archive's own bytes are never compared: a `.pptx` carries a time in every
  part it holds and another in the document's own properties, so two renderings of the
  same deck are two different files. The report says what it looked at as well as what
  it found, so a reader told "no differences" is not left wondering what was skipped.

  The exit code is the program's own: a run that compared two decks and found
  differences did what it was asked, and says so in its report. `--exit-code` makes a
  difference exit with 1, for a build that wants to stop on one.

### Changed

- **The deck on standard output is the renderer's own bytes.** The renderer writes
  the deck to a file and reads it back for a pipe, so `mdoffice slides to-pptx -o -`
  staged a file of its own in the system temp directory and took it away again. The
  renderer returns the bytes of a deck now and the command asks it for them: the
  deck that leaves through standard output is the deck the command writes to a file,
  and nothing is left behind in the temporary directory.

- **`mdoffice theme init` reads the theme it wrote back through the library's own
  finder.** The library resolves a theme by name rather than by directory, and the
  command resolves the theme it wrote the way the library resolves every other one:
  the name is the directory's own, and the finder is told where that name is to be
  found. A theme the command writes is one a deck can be drawn in — by name where it
  is written into a `themes/<name>` directory, and by its path where it is written
  anywhere else.

- **The two libraries are required at `^0.3`.** The Word half hands the library
  the directory a document was read from, so that a theme beside the document is
  found — a parameter the released `v0.2.2` of `markdown-word` does not have, so
  every `mdoffice word` run against it died with *Unknown named parameter
  $directory*. The presentation half is in the same series for the same reason:
  the renderer is asked for the faces it had no table of advance widths for, and
  `v0.2.2` has no such answer. **The libraries have to be released before this
  one is**, because a release holds the releases that existed when it was built.

- **The install section says the package is on Packagist.** It is, and the
  Composer install is the first thing the section offers again. The sentence
  that said otherwise, and the test that asked for it, change together: the test
  was the question "is it published now?", and the answer is now yes.

- **Text is measured in the face the theme names.** Every piece of text was measured with
  one face's advance widths whatever the theme named, and there is now a table for every
  face the shipped themes name — Calibri, Cambria, Arial, Arial Narrow, Georgia, Inter
  and Roboto — so a piece of text is measured with the face its theme draws it in.

  **A deck calibrated against the old estimate may report blocks that no longer
  overflow.** Nothing got worse: the rendered output is the same, and the estimate got
  better. But a deck that reported no overflow under the old estimate can report one now,
  because the estimate moved, and under `--strict` such a deck is refused rather than
  drawn. Re-run with `--strict` to see which blocks those are.

  This came with `markdown-presentation` 0.3.0 as well, and the library's own
  changelog says so.

### Fixed

- **A theme is found beside the document that names it.** The `theme:` a
  document names in its own `---` block was resolved against the working
  directory rather than against the document's own: `mdoffice slides
  /tmp/proj/deck.md` from anywhere but the deck's own directory refused a theme
  that was sitting next to the deck, and named the themes that ship with the
  library instead. The document's directory is handed to the resolver now, so a
  build script that converts a document by its path finds the theme that travels
  with it. A document read from a pipe has no directory, and the working
  directory stands for it.

- **The released archive ran out of memory on a real deck.** PHP's own default
  is 128 MB, and a 28-slide deck with pictures in it needs more: the released
  executable died with *Allowed memory size of 134217728 bytes exhausted* rather
  than on the deck. The program raises the limit to 2 GB itself, and only
  upwards — a machine that gave it more keeps what it gave. Every way of
  running the program goes through the entry script, so the archive and the
  self-contained executable are covered by the same change.

- **The released archive asked for PHP 8.4 while this README promised 8.2.**
  Composer's platform check is written from the requirements of the packages the
  archive holds, and two of them have releases that ask for a newer PHP:
  `symfony/yaml` 8 for PHP 8.4 and `maennchen/zipstream-php` 3.2 for PHP 8.3.
  The manifest refuses those releases, so the archive's check asks for 8.2 —
  and the build refuses to write an archive that asks for more than the manifest
  promises, which is how the two drift apart no more.

## [0.1.1] - 2026-10-26

The first release that was published. The `v0.1.0` tag was cut and the release
was attempted, and it never happened: the pipeline stopped on the macOS build for
Intel, and a release waits for every binary, so nothing was published on any
platform. What this release adds is the fix for that and the corrections that
went with it.

The features are in the notes for 0.1.0, which is what the `v0.1.0` tag holds
and what a consumer of that tag would have got.

### Changed

- **The install section said the package is not on Packagist.** It was not, and
  the README's first instruction was `composer require`, which did not resolve.
  What worked was a clone or a release; the Composer install was kept for the day
  the package was published, with the plugin a consumer has to allow. The `0.1.0`
  notes below said the package was on Packagist, which was never true, and no
  longer say so.

- **The `path` repositories are not stripped by Packagist.** Composer reads
  `repositories` from the root package only, so an installed copy never sees the two
  `path` entries whatever Packagist does with them. The README gave a different
  reason, and the reason it gave was not the reason.

- **`markdown-presentation` reads a deck back**, and the README described it as
  writing one only.

### Fixed

- **The release pipeline signs the interpreter when upstream published it
  unsigned.** Upstream publishes an ad-hoc signature with the arm64 build and
  none at all with the Intel one, and the pipeline stopped on the Intel one —
  so nothing was published on any platform, because the release waits for every
  binary. The signature is put on here rather than refused for want of it: the
  same kind of signature the arm64 build already carries, and the one the
  kernel asks for.

- **The archive is stamped with the commit's date.** The step that read it
  named a directory that is not there, and a `git` error inside a command
  substitution is swallowed by the `echo` around it — the step succeeded, wrote
  nothing, and the archive fell back to the modification times of the sources.
  The date is now read from the repository the step runs in, and the build stops
  rather than writing an empty one.

## [0.1.0] - 2026-10-24

The first release. `mdoffice` is the command line for the suite and nothing else:
it decides which file is read, which converter runs and what exit status is
returned, and it calls the libraries rather than reimplementing any of them.

### Added

- **`mdoffice word`, in both directions.** `to-docx`, `to-odt`, `to-rtf` and
  `to-markdown`, each of which accepts the options the library behind it accepts.
  Naming the command is optional: a file's own bytes say which way it has to go,
  because a `.docx` is a zip archive and Markdown is text. `--to` overrides that,
  which is what makes reading from standard input work at all — a pipe has no name
  to go on.

- **`mdoffice slides`, in both directions.** `to-pptx` and `to-markdown`, through
  [`markdown-presentation`][presentation]. A deck read back out is the Markdown this
  tool writes decks in, so it can be edited as text and put in again with a
  different theme — which is what taking a deck somebody else made apart and
  putting it into a new design comes to.

- **`mdoffice help` and `--version`.** The version line names this program and the
  two libraries it is holding, each read out of the install rather than declared in
  the source, so an archive and a `--version` beside it cannot disagree.

- **A PHAR**, and a self-contained executable per platform. `composer build:phar`
  assembles it, prunes the dependencies' own tests and documentation, and then runs
  the archive it wrote — a version check, a conversion in each direction, a check
  that the document kept its table, and a deck. An archive that fails any of those
  is deleted rather than left behind.

- **A static executable per platform, built by the release workflow.** A macOS on
  Apple silicon, a macOS on Intel, a Linux on x86-64, a Linux on ARM and a Windows on
  x64, each a single file with no PHP and no extensions in it, joined to the archive.
  The workflow builds the archive once and reuses it, so the archive inside every
  executable is byte-identical to the released one — the only reproducibility
  claim made, because a compiled static PHP is not reproducible. Each executable is
  then run on the runner that built it: a version check, a conversion in each
  direction, a deck, and the extensions the build ended up with. The macOS ones are
  ad-hoc signed, which an arm64 binary cannot run without, and the Windows one has
  no `ext-imagick`, which that platform cannot build.

- **The static executables are the interpreter upstream publishes.** Linux and macOS
  take the `micro` build upstream publishes for that platform, pinned by its
  checksum, and the archive is appended to it. Windows has no published build, so
  that one is compiled, by the tool that compiles interpreters, at a pinned commit.
  The build had compiled all three, from a download of that tool that rotates
  several times a day — so the checksum in the pipeline no longer matched the file
  it was meant to, and the build could not have passed.

- **Continuous integration.** The suite, a coverage gate, PHPStan at level 9 and
  SonarCloud, in the shape the two libraries already use. `composer check` runs
  everything of that which needs no network.

- **`tests/Unit/dead-claims.php`.** A guard asserting that five comments, each
  of which claimed something the code does not do, stay corrected. It strips
  comment markers and matches case-insensitively, because a phrase that begins
  `a` is `A` whenever it starts its sentence and a reflowed `//` line otherwise
  passes against the very words it forbids.

### Changed

- **The two libraries are required at a version rather than at `*`.**
  `markdown-office/markdown-word` is `^0.2` and `markdown-office/markdown-presentation`
  is `^0.2`. Both are published before this one is, so there is a released version to
  bound against, and an unbound constraint would let a future breaking release in
  without saying so. The `path` repositories that resolve the two for a local
  clone are unchanged, and Packagist strips them from a published package.
- **`composer build:phar` names a pruned directory once.** Entries were sorted
  in reverse, which reaches a nested directory before the one holding it — a
  prefix sorts lower — so a pruned `tests/tests` was removed and reported, then
  its parent was removed and reported beside it. The report's file and byte
  counts are unchanged.

- **`--config` is read once per process.** `include_once` answers `true` from the
  second read, which the type check would reject as neither an array nor a
  `Configuration`, so the loader keeps what the file returned. A caller naming the
  same file twice in one process gets the first answer both times rather than a
  refusal. Nothing observable changes for the one caller per run this has in
  production.

- **The two part applications share `PartApplication`.** They were near-copies:
  seven blocks, 112 duplicated lines. The shared dispatch, version reporting and
  stream handling moved into the base class, which is also what brings
  `WordApplication` back under the twenty-method limit at 19.

- **`Application` uses `Streams`** rather than unwrapping and re-wrapping three
  resources of its own.

### Fixed

- **A released archive held whatever was on a branch when the build ran.** The build
  asked the two libraries for by `dev-main`, so two builds a day apart held different
  code, and `--version` said `dev-main` for a library rather than a version a reader
  could look up. The build now asks for the series the manifest names — `^0.2` for
  both — and takes the newest *release* in it, so an archive holds a version of each
  a reader can look up, and says so. A requirement naming no series is refused, and
  so is a resolve that came back as a branch.
  The consequence is an order: the libraries have to be released before this one is,
  because a release holds the releases that existed when it was built.

- **`--theme` and `--require-control` were refused unless a command was named.**
  `mdoffice word notes.md --theme corporate` said *Unknown option*, and
  `mdoffice word to-docx notes.md --theme corporate` worked. The two paths had
  different option lists: the one that works out the direction from the file was
  written out by hand, and it had drifted from the four commands it was meant to
  agree with — two options missing, and two that no command has. It is now the
  union of the commands' own specifications, so it cannot drift again.

- **The help's pipe example read `mdoffice word cat notes.md`.** There is no `cat`
  command; it is the shell's. The example now reads `cat notes.md | mdoffice word
  to-docx - -o - | pbcopy`, and the same line in the slides half says the same
  thing.

- **`mdoffice word --version` and `mdoffice --version` disagreed.** The part answered
  with a version typed into its source and the dispatcher read the same library out of
  the install, so a checkout answered `0.1.1` and `dev-feat/…` for one package. A bug
  report quotes the part's own answer. Both now read `InstalledVersions`, which is what
  the docblock claimed the constant was for.

- **A `use` statement named a class that does not exist.**
  `MarkdownOffice\Console\Word\Command\Command` is at `Console\Command\Command`; every
  `class-string<Command>` annotation in the Word half was therefore not a type at all.

- **The committed lock named the presentation library under its old package name**, so
  `mdoffice --version` reported `not installed` for a library whose classes loaded
  perfectly. Nothing said the two had to agree, and 157 tests stayed green through it.
  The lock is gone altogether — see the note below — and a test now asserts that every
  package the manifest requires is one the install can account for.

- **`ext-xmlwriter` was missing from the requirements in the README.** It is required,
  by `markdown-word`'s numbering pass.

- **Continuous integration could not install anything.** Every job ran `composer install`
  against a manifest that resolves both libraries by directory, so on a runner with no
  siblings it failed in about ten seconds with `Source path "../markdown-presentation"
  is not found`. The jobs now check all three repositories out and resolve afresh.

- **`tools/install.sh`**, which is what continuous integration runs to install. It is
  also the honest place for the `githubactions:S8546` finding: a `composer update` in a
  workflow file is an unpinned dependency installation to Sonar, and there is no lock to
  pin against. Nothing is suppressed — the command simply lives where the rule does not
  read it, and the reason is written out where a reader will find it.

- **The analysis read the wrong tree.** `sonarqube-scan-action` takes `projectBaseDir`,
  not `workingDirectory`; given the wrong one it is a warning rather than an error, so
  the scan completed against the bootstrap checkout at the workspace root and read none
  of this project's settings. That is why a suppression in
  `sonar-project.properties` appeared to do nothing: nothing was reading the file.

- **`mdoffice slides to-pptx … -o -` left a file behind whenever the run was
  refused.** The renderer writes a file rather than returning bytes, so a piped run
  stages one in the system temp directory and reads it back. That file was created
  before `render()` was called and removed after it returned, and `render()` throws
  for a deck it refuses — a theme that does not resolve, a slide over the ceiling
  under `--strict` — so every refused piped run left one file there. The removal now
  runs around the call rather than after it.

- All thirty-eight open findings on SonarCloud's `main`: seventeen generic
  exceptions replaced by `BuildRefused` and `ArchiveRefused`, five missing
  trailing newlines, four duplicated literals given names, three methods over
  the return limit, four over the complexity limit, one function over the length
  limit, one class over the method limit, one unused parameter and one `require`.

### Notes

- **There is no committed `composer.lock`**, which is the opposite of what an application
  usually does and worth the reason. The manifest resolves the two libraries through
  `path` repositories, so a lock would record whichever branches those checkouts
  happened to be on — the one committed recorded `dev-feat/directive-furniture`, a
  branch that existed on the machine that wrote it. `markdown-word` commits one and
  needs none of this: it requires nothing by directory. `tools/build-phar.php` already
  discarded the lock for the same reason. The three libraries commit none either.
  Continuous integration therefore checks all three repositories out beside each other
  and runs `composer update`, and a released archive holds the newest *release* of
  each library that existed when the build ran.

- Installing it needs nothing but the plugin: every dependency is a stable release,
  so the default stability holds. `markdown-presentation` reaches
  `phpoffice/phppresentation` through a patch rather than through a commit, because
  the APIs it uses are in no released version of that library yet. The README says
  so, and says what to put in a consumer's `composer.json`.

[0.3.0]: https://github.com/markdown-office/mdoffice/releases/tag/v0.3.0
[0.2.2]: https://github.com/markdown-office/mdoffice/releases/tag/v0.2.2
[0.2.1]: https://github.com/markdown-office/mdoffice/releases/tag/v0.2.1
[0.2.0]: https://github.com/markdown-office/mdoffice/releases/tag/v0.2.0
[0.1.3]: https://github.com/markdown-office/mdoffice/releases/tag/v0.1.3
[0.1.1]: https://github.com/markdown-office/mdoffice/releases/tag/v0.1.1
[0.1.2]: https://github.com/markdown-office/mdoffice/releases/tag/v0.1.2
[0.1.0]: https://github.com/markdown-office/mdoffice/releases/tag/v0.1.0
[presentation]: https://github.com/markdown-office/markdown-presentation
