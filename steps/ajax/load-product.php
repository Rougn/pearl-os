<?php
header('Content-Type: application/json');
include '../../global-library/database.php';

$categoryId = $_POST['categoryId'] ?? '';

$response = [
    'groups' => []
];

if ($categoryId === 'All' || $categoryId === '') {
    // Fetch all categories
    $catStmt = $conn->prepare("SELECT c_id, cat_name FROM tbl_category WHERE is_deleted != 1 ORDER BY cat_name ASC");
    $catStmt->execute();
    $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($categories as $category) {
        $categoryId = $category['c_id'];
        $categoryName = $category['cat_name'];

        // Fetch products for this category
        $prodStmt = $conn->prepare("SELECT * FROM tbl_product WHERE is_deleted != 1 AND c_id = :categoryId ORDER BY p_name ASC");
        $prodStmt->execute([':categoryId' => $categoryId]);

        $products = [];
        while ($item = $prodStmt->fetch(PDO::FETCH_ASSOC)) {
            $image = $item['p_image']
                ? 'https://pearl-os.triapps.tech/assets/images/product/' . $item['p_image']
                : WEB_ROOT . 'assets/images/angrymonkei.JPG';

            // Fetch sizes for this product
            $sizeStmt = $conn->prepare("SELECT size, price FROM tbl_product_size WHERE p_id = :p_id AND is_deleted != 1 ORDER BY size ASC");
            $sizeStmt->execute([':p_id' => $item['p_id']]);
            $sizes = [];
            while ($size = $sizeStmt->fetch(PDO::FETCH_ASSOC)) {
                $sizes[] = [
                    'size' => $size['size'],
                    'price' => number_format($size['price'], 2)
                ];
            }

            $products[] = [
                'p_id' => $item['p_id'], // optional
                'name' => $item['p_name'],
                'description' => $item['p_description'] ?: '-',
                'price' => number_format($item['p_price'], 2),
                'image' => $image,
                'sizes' => $sizes
            ];
        }


        if (!empty($products)) {
            $response['groups'][] = [
                'categoryTitle' => $categoryName,
                'products' => $products
            ];
        }
    }
} else {
    // Single category view
    $catStmt = $conn->prepare("SELECT cat_name FROM tbl_category WHERE c_id = :categoryId LIMIT 1");
    $catStmt->execute([':categoryId' => $categoryId]);
    $category = $catStmt->fetch(PDO::FETCH_ASSOC);

    $categoryTitle = $category ? $category['cat_name'] : 'Unknown Category';

    $stmt = $conn->prepare("SELECT * FROM tbl_product WHERE is_deleted != 1 AND c_id = :categoryId ORDER BY p_name ASC");
    $stmt->execute([':categoryId' => $categoryId]);

    $products = [];
    while ($item = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $image = $item['p_image']
            ? 'https://pearl-os.triapps.tech/assets/images/product/' . $item['p_image']
            : WEB_ROOT . 'assets/images/angrymonkei.JPG';

        // Fetch sizes for this product
        $sizeStmt = $conn->prepare("SELECT size, price FROM tbl_product_size WHERE p_id = :p_id AND is_deleted != 1 ORDER BY size ASC");
        $sizeStmt->execute([':p_id' => $item['p_id']]);
        $sizes = [];
        while ($size = $sizeStmt->fetch(PDO::FETCH_ASSOC)) {
            $sizes[] = [
                'size' => $size['size'],
                'price' => number_format($size['price'], 2)
            ];
        }

        $products[] = [
            'p_id' => $item['p_id'], // optional
            'name' => $item['p_name'],
            'description' => $item['p_description'] ?: '-',
            'price' => number_format($item['p_price'], 2),
            'image' => $image,
            'sizes' => $sizes
        ];
    }


    $response['groups'][] = [
        'categoryTitle' => $categoryTitle,
        'products' => $products
    ];
}

echo json_encode($response);
exit;
