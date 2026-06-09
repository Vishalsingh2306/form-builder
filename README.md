# Form Builder

A dynamic drag-and-drop Form Builder developed using Laravel Blade, Bootstrap, and Vanilla JavaScript. The application enables users to create and customize forms through an intuitive visual interface.

## Project Setup

Run the following command to start the application:

```bash
php artisan serve
```

After the server starts, open the application in your browser:

```text
http://localhost:8000
```

---

## Features

### Form Building

* Drag and drop fields from the field palette to the form canvas
* Reorder fields within the canvas using drag-and-drop
* Duplicate existing fields
* Delete fields from the form

### Field Configuration

* Edit field labels
* Configure placeholders
* Mark fields as required
* Configure options for Dropdowns, Radio Buttons, and Checkboxes
* Automatically preload existing field values when editing

### Supported Field Types

* Text Input
* Text Area
* Number Input
* Email Input
* Phone Input
* Dropdown
* Radio Buttons
* Checkboxes
* Date Picker
* File Upload
* Title
* Description
* New Line
* Page Break
* Hidden Field
* State
* City
* State & City

### JSON Schema Generation

* The Next button generates and displays the complete form schema in JSON format
* JSON output includes:

  * Field Type
  * Label
  * Required Status
  * Placeholder
  * Options (where applicable)

---

## Drag and Drop Implementation

The application uses the native HTML5 Drag and Drop API without any third-party libraries.

### Approach

* Fields are dragged from the field palette and dropped onto the form canvas.
* A `draggedField` object stores information about the selected field during drag operations.
* The canvas listens for drop events and dynamically renders the field.
* Existing fields can be reordered using drag-and-drop functionality.
* Position calculations are handled using `getBoundingClientRect()` to determine the correct insertion point.

### Benefits

* No external dependencies required
* Lightweight and efficient implementation
* Seamless integration with Laravel Blade and Vanilla JavaScript

---
## Sample JSON Output

```json
[
  {
    "type": "text",
    "label": "First Name",
    "required": true,
    "placeholder": "Enter first name"
  },
  {
    "type": "dropdown",
    "label": "Country",
    "required": false,
    "options": [
      "India",
      "USA",
      "UAE"
    ]
  }
]
```

---

## Contact:-
vishal2306singh@gmail.com
