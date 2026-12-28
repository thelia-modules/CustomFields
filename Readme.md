# Custom Fields

A Thelia module to add custom fields to products, content, categories, and folders with multi-language support.

## Features

- Create custom fields with different types (text, textarea, wysiwyg, checkbox, image, content (ID), product (ID), folder (ID), category (ID), repeater)
- Repeaters: sortable lists of rows, each row holding the same sub-fields
- Option pages: back-office pages that group fields not attached to an entity
- Assign custom fields to multiple sources (product, content, category, folder, general)
- Multi-language support for field values
- Tab integration in back-office edit pages
- Smarty functions for front-office display

## Installation

1. `composer require thelia/custom-fields-module`
2. Activate the module in the back-office

## Usage

### Back-Office

1. **Create Custom Fields**: Go to Tools > Custom Fields
   - Enter a title and unique code (e.g., `warranty_period`)
   - Select field type
   - Choose which sources can use this field (product, content, category, folder, general)

2. **Edit Field Values**: When editing a product/content/category/folder:
   - Navigate to the "Custom Fields" tab
   - Enter values for each language using the language selector
   - Save changes

3. **Edit Field Values General**: Go to Tools > Custom Fields
    - Navigate to the "General Fields" tab
    - Enter values for each language using the language selector
    - Save changes

4. **Option pages**: Go to Tools > Custom Fields, "Option Pages" tab
    - Create a page with a title and a unique code (e.g., `header_menu`)
    - Create a custom field with this option page as source
    - The page appears in the "Option Pages" entry of the main menu

5. **Repeaters**: Create a field of type `repeater`, then add its sub-fields from the field page.
   Rows can be added, removed and reordered by drag and drop.

### Front-Office (Smarty templates)

Display a value with `custom_field_value`:

```smarty
{* Current locale *}
{custom_field_value code="warranty_period" source="product" source_id=$ID}

{* General field *}
{custom_field_value code="warranty_period"}

{* Option page field *}
{custom_field_value code="phone" source="option_page_contact"}
```

Read a repeater with `custom_field_repeater`. Rows are assigned to the given variable, indexed by sub-field code:

```smarty
{custom_field_repeater code="links" source="option_page_header_menu" assign="rows"}
{foreach $rows as $row}
    <a href="{$row.address}">{$row.label}</a>
{/foreach}
```

**Parameters:**
- `code`: The custom field code
- `source`: `product`, `content`, `category`, `folder`, `general` or `option_page_<code>` (default: `general`)
- `source_id`: The entity ID (not needed for `general` and option pages)
- `locale` (optional): Defaults to the current session locale
- `assign`: Variable receiving the rows (`custom_field_repeater` only)

An image field returns the image ID, to be used with the `custom_field_image_loop` loop. In a repeater row, it returns the image URL.
