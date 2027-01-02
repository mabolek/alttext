# AltText

Writes text alternatives for images in TYPO3 with [AltText.ai](https://alttext.ai/).

You find the button "Generate Text Alternative"

- next to the text alternative in the metadata of a file and in the images of a page or content element, and
- in the Media module, for single files and for all images in a folder.

If an image already has a text, you choose between the current and the new one.

## Installation

You need TYPO3 v14.3.11 or later and an API key from AltText.ai.

```bash
ddev composer require mabolek/alttext
ddev typo3 extension:setup
ddev typo3 cache:flush
```

Enter the key in the extension configuration. On a server, you can set it with the environment variable `HIGHLEVEL_ALTTEXT_APIKEY` instead.

| Setting | Description |
|---|---|
| `apiKey` | Your API key |
| `keepExistingText` | Never replaces a text. Editors have to empty the field first to get a new one. |

## What Leaves Your Server

The images you use the button for are sent to AltText.ai. Larger ones are made smaller first. Please check that this fits your privacy policy. AltText.ai can charge you for each image.

## One File

This extension is also an example for [Highlevel](https://github.com/mabolek/highlevel). The whole integration is in [Configuration/Highlevel.yaml](Configuration/Highlevel.yaml). There is no PHP code.

To describe all existing images, use the command line:

```bash
ddev typo3 highlevel:button:run highlevel-alttext-generatealttext sys_file_metadata.alternative --dry-run
```

## Run the Tests

```bash
ddev composer install
ddev composer ci:static
ddev composer ci:tests
```

The tests use simulated answers and never contact AltText.ai.

## License

GPL-2.0-or-later, see [LICENSE](LICENSE). This extension is not made by AltText.ai.
