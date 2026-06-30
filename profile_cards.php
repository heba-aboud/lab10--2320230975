<?php
// ============================================
// TODO 1: Create an associative array of 5 people
// Each person: name, role, skills (array), image_url
// Roles: Developer / Designer / Manager / Analyst / Tester
// ============================================
$people = [
    [
        "name" => "Ahmad Hassan",
        "role" => "Developer",
        "skills" => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "https://png.pngtree.com/png-clipart/20250125/original/pngtree-young-man-graphic-designer-working-on-laptop-in-studio-png-image_20082236.png"
    ],
    [
        "name" => "Sara Ali",
        "role" => "Designer",
        "skills" => ["Figma", "Adobe XD", "CSS"],
        "image_url" => "https://png.pngtree.com/png-vector/20250926/ourmid/pngtree-animated-muslim-woman-wearing-hijab-working-on-a-laptop-png-image_17570046.webp"
    ],
    [
        "name" => "Omar Khalil",
        "role" => "Manager",
        "skills" => ["Scrum", "Jira", "Leadership"],
        "image_url" => "https://png.pngtree.com/png-clipart/20250125/original/pngtree-young-man-graphic-designer-working-on-laptop-in-studio-png-image_20082236.png"
    ],
    [
        "name" => "Layla Nasser",
        "role" => "Analyst",
        "skills" => ["Excel", "Power BI", "SQL"],
        "image_url" => "https://png.pngtree.com/png-vector/20250926/ourmid/pngtree-animated-muslim-woman-wearing-hijab-working-on-a-laptop-png-image_17570046.webp"
    ],
    [
        "name" => "Khaled Sharif",
        "role" => "Tester",
        "skills" => ["Selenium", "Jest", "Postman"],
        "image_url" => "https://png.pngtree.com/png-clipart/20250125/original/pngtree-young-man-graphic-designer-working-on-laptop-in-studio-png-image_20082236.png"
    ],
];

// ============================================
// TODO 2: Function renderCard($person)
// Returns formatted HTML for one card
// ============================================
function renderCard(array $person): string
{
    $color = getCardColor($person["role"]);
    $skills = implode(", ", $person["skills"]);

    return "
    <div class='card' style='border-top: 4px solid {$color};'>
        <div class='card-body'>
            <img src='" . htmlspecialchars($person["image_url"]) . "'
                 alt='" . htmlspecialchars($person["name"]) . "'>
            <h3>" . htmlspecialchars($person["name"]) . "</h3>
            <span class='role' style='background:{$color}22; color:{$color};'>"
        . htmlspecialchars($person["role"]) .
        "</span>
            <p class='skills'>" . htmlspecialchars($skills) . "</p>
        </div>
    </div>";
}

// ============================================
// TODO 4: Function getCardColor($role)
// Returns a color based on the role using match
// ============================================
function getCardColor(string $role): string
{
    return match ($role) {
        "Developer" => "#7c4dff",
        "Designer" => "#ff4081",
        "Manager" => "#00bfa5",
        "Analyst" => "#ff6d00",
        "Tester" => "#2979ff",
        default => "#757575",
    };
}

// ============================================
// TODO 5: Total count + current date
// ============================================
$totalPeople = count($people);
$currentDate = date("F j, Y"); // e.g. June 30, 2026

// ============================================
// TODO 6: Search form — filter by name (GET)
// ============================================
$searchQuery = $_GET["search"] ?? "";
if (!empty($searchQuery)) {
    $people = array_filter($people, function ($p) use ($searchQuery) {
        return stripos($p["name"], $searchQuery) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e0e0e0;
            line-height: 1.6;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #ce93d8;
        }

        .header h1 {
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 5px;
        }

        .header h1 span {
            color: #ce93d8;
        }


        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 15px 30px;
            text-align: center;
        }

        .stat-box .number {
            font-size: 2rem;
            font-weight: 800;
            color: #ce93d8;
        }

        .stat-box .label {
            font-size: 0.85rem;
            color: #888;
        }

        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }

        .search-form input[type="text"] {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e0e0e0;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            width: 300px;
            outline: none;
            font-family: 'Inter', sans-serif;
        }

        .search-form input[type="text"]:focus {
            border-color: #ce93d8;
        }

        .search-form button {
            background: #ce93d8;
            color: #1a1a2e;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 10px;
            font-family: 'Inter', sans-serif;
        }

        .search-form button:hover {
            background: #e1bee7;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .card-body {
            padding: 25px;
            text-align: center;
        }

        .card-body img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid rgba(255, 255, 255, 0.1);
        }

        .card-body h3 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .card-body .role {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .card-body .skills {
            color: #888;
            font-size: 0.85rem;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            color: #666;
            font-size: 1.1rem;
            grid-column: 1 / -1;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: #555;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Profile <span>Card Generator</span></h1>
    </div>

    <div class="container">

        <!-- TODO 5: Display stats -->
        <div class="stats">
            <div class="stat-box">
                <div class="number"><?php echo $totalPeople; ?></div>
                <div class="label">Total People</div>
            </div>
            <div class="stat-box">
                <div class="number" style="font-size:1.2rem;"><?php echo $currentDate; ?></div>
                <div class="label">Current Date</div>
            </div>
        </div>

        <!-- TODO 6: Search form -->
        <form class="search-form" method="GET" action="">
            <input type="text" name="search" placeholder="Search by name..."
                value="<?php echo htmlspecialchars($searchQuery); ?>">
            <button type="submit">Search</button>
        </form>

        <!-- TODO 3: Loop using foreach and call renderCard() for each person -->
        <div class="cards-grid">
            <?php if (!empty($people)): ?>
                <?php foreach ($people as $person): ?>
                    <?php echo renderCard($person); ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>No results found for "<?php echo htmlspecialchars($searchQuery); ?>"</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>

</html>