<?php
session_start();

if (!isset($_SESSION['categories']) || !is_array($_SESSION['categories'])) {
    $_SESSION['categories'] = [
        [
            'id'      => 1,
            'name'    => 'Antiseptic',
            'type'    => 'Liquid',
            'created' => '24 Oct 2026',
        ],
        [
            'id'      => 2,
            'name'    => 'Vitamin',
            'type'    => 'Solid',
            'created' => '24 Oct 2026',
        ],
        [
            'id'      => 3,
            'name'    => 'Napa Syrup',
            'type'    => 'Liquid',
            'created' => '24 Oct 2026',
        ],
        [
            'id'      => 4,
            'name'    => 'Glavisol Syrup',
            'type'    => 'Liquid',
            'created' => '24 Oct 2026',
        ],
        [
            'id'      => 5,
            'name'    => 'Antibiotic',
            'type'    => 'Solid',
            'created' => '24 Oct 2026',
        ],
        [
            'id'      => 6,
            'name'    => 'Painkiller',
            'type'    => 'Solid',
            'created' => '24 Oct 2026',
        ],
    ];
}

// Delete category 
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $found     = false;

    foreach ($_SESSION['categories'] as $i => $cat) {
        if ((int)$cat['id'] === $delete_id) {
            $found = true;
            array_splice($_SESSION['categories'], $i, 1);
            $_SESSION['success'] = "Category deleted successfully.";
            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Category not found.";
    }

    unset($_SESSION['edit_category']);
    header("Location: ../views/AdminCategories.php");
    exit();
}

// Save / Update category 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = isset($_POST['category_name']) ? trim((string)$_POST['category_name']) : '';
    $type      = isset($_POST['type']) ? trim((string)$_POST['type']) : '';
    $edit_id   = isset($_POST['edit_id']) ? trim((string)$_POST['edit_id']) : '';
    $errors    = [];

    if ($name === '') {
        $errors[] = "Category name is required.";
    }

    if ($type === '' || !in_array($type, ['Liquid', 'Solid'], true)) {
        $errors[] = "Please select a valid type (Liquid or Solid).";
    }

    $_SESSION['old_category'] = [
        'edit_id'       => $edit_id,
        'category_name' => $name,
        'type'          => $type,
    ];

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../views/AdminCategories.php");
        exit();
    }

    if ($edit_id !== '' && ctype_digit($edit_id)) {
        $target_id = (int)$edit_id;
        $updated   = false;

        foreach ($_SESSION['categories'] as $i => $cat) {
            if ((int)$cat['id'] === $target_id) {
                $_SESSION['categories'][$i]['name'] = $name;
                $_SESSION['categories'][$i]['type'] = $type;
                $updated = true;
                break;
            }
        }

        if ($updated) {
            $_SESSION['success'] = "Category updated successfully.";
        } else {
            $_SESSION['error'] = "Category not found.";
        }
    } else {
        $max_id = 0;
        foreach ($_SESSION['categories'] as $cat) {
            if ((int)$cat['id'] > $max_id) {
                $max_id = (int)$cat['id'];
            }
        }

        $_SESSION['categories'][] = [
            'id'      => $max_id + 1,
            'name'    => $name,
            'type'    => $type,
            'created' => date('d M Y'),
        ];
        $_SESSION['success'] = "Category saved successfully!";
    }

    unset($_SESSION['old_category'], $_SESSION['edit_category']);
    header("Location: ../views/AdminCategories.php");
    exit();
}

// Edit load 
$edit_category = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];

    foreach ($_SESSION['categories'] as $cat) {
        if ((int)$cat['id'] === $edit_id) {
            $edit_category = [
                'edit_id'       => (string)$cat['id'],
                'category_name' => (string)$cat['name'],
                'type'          => (string)$cat['type'],
            ];
            break;
        }
    }

    if ($edit_category === null) {
        $_SESSION['error'] = "Category not found.";
    } else {
        $_SESSION['edit_category'] = $edit_category;
    }
}

$_SESSION['categories_view_data'] = $_SESSION['categories'];

header("Location: ../views/AdminCategories.php");
exit();
