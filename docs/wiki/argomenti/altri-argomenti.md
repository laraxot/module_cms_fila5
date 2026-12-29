---
title: "Cms · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, altri-argomenti]
qmd: "Cms Altri argomenti"
---

# Cms · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Customizing Your Site {#customizing}](#customizing-your-site-1-403a5558bf) · `customizing-your-site_1.md`
  - variante [`customizing-your-site-1.md`](#customizing-your-site-1-fc7c3272eb)
- [license](#license-2ef31b8970) · `root-md-files/license.md`

<a id="customizing-your-site-1-403a5558bf"></a>

## Customizing Your Site {#customizing}

Fonte `customizing-your-site_1.md`

#### Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

#### Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

### h1 Heading
#### h2 Heading
##### h3 Heading
###### h4 Heading
###### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#customizing-your-site-1-403a5558bf)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>
##### Versione HEAD

#### Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](../../../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Cms/project_docs/customizing-your-site.md)

##### Versione Incoming

---
* [customizing-your-site.md](../reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](../reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](../reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](../reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](../reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)

<a id="customizing-your-site-1-fc7c3272eb"></a>

Variante `customizing-your-site-1.md` di `customizing-your-site_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site 1"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
~~~

</details>


<a id="license-2ef31b8970"></a>

## license

Fonte `root-md-files/license.md`

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
