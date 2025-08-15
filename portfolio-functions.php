<?php
require_once 'config.php';

function getPortfolioItems($limit = null) {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM portfolio ORDER BY project_date DESC";
        if ($limit) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $pdo->prepare($sql);
        
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        $output = '';
        
        foreach ($items as $item) {
            $output .= '
            <div class="portfolio-item ' . $item['category'] . ' wow fadeInUp">
                <img src="' . $item['image_url'] . '" alt="' . $item['title'] . '" class="portfolio-img">
                <div class="portfolio-overlay">
                    <h3>' . $item['title'] . '</h3>
                    <p>' . substr($item['description'], 0, 100) . '...</p>
                    <a href="portfolio-single.php?id=' . $item['id'] . '" class="portfolio-link">View Project <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>';
        }
        
        return $output;
        
    } catch (PDOException $e) {
        return '<p>Error loading portfolio items: ' . $e->getMessage() . '</p>';
    }
}

function getPortfolioItemById($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}
?>