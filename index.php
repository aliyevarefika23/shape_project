<?php

require_once __DIR__ . '/classes/ShapeRepository.php';
require_once __DIR__ . '/classes/ShapeFactory.php';

$repo = new ShapeRepository(__DIR__ . '/data/shapes.json');
$shapes = $repo->all();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $newShape = ShapeFactory::fromArray([
            'id' => uniqid('shape_', true),
            'type' => $_POST['type'] ?? 'square',
            'x' => $_POST['x'] ?? 30,
            'y' => $_POST['y'] ?? 30,
            'size' => $_POST['size'] ?? 40,
            'color' => $_POST['color'] ?? '#3b82f6',
        ]);

        $shapes[] = $newShape;
        $message = 'Yeni fiqur yaradildi.';
    }

    if ($action === 'delete') {
        $id = (string) ($_POST['id'] ?? '');
        $shapes = array_values(array_filter(
            $shapes,
            static function (Shape $shape) use ($id): bool {
                return $shape->getId() !== $id;
            }
        ));
        $message = 'Fiqur silindi.';
    }

    if ($action === 'move') {
        $id = (string) ($_POST['id'] ?? '');
        $dx = (float) ($_POST['dx'] ?? 0);
        $dy = (float) ($_POST['dy'] ?? 0);

        foreach ($shapes as $shape) {
            if ($shape->getId() === $id) {
                $shape->move($dx, $dy);
                break;
            }
        }
        $message = 'Fiqur hereket etdirildi.';
    }

    if ($action === 'update') {
        $id = (string) ($_POST['id'] ?? '');
        $x = (float) ($_POST['x'] ?? 0);
        $y = (float) ($_POST['y'] ?? 0);
        $size = (float) ($_POST['size'] ?? 40);
        $color = (string) ($_POST['color'] ?? '#3b82f6');

        foreach ($shapes as $shape) {
            if ($shape->getId() === $id) {
                $shape->setX($x);
                $shape->setY($y);
                $shape->setSize($size);
                $shape->setColor($color);
                break;
            }
        }
        $message = 'Fiqur yenilendi.';
    }

    if ($action === 'update_position') {
        $id = (string) ($_POST['id'] ?? '');
        $x = (float) ($_POST['x'] ?? 0);
        $y = (float) ($_POST['y'] ?? 0);

        foreach ($shapes as $shape) {
            if ($shape->getId() === $id) {
                $shape->setX($x);
                $shape->setY($y);
                break;
            }
        }

        $repo->saveAll($shapes);
        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
        exit;
    }

    $repo->saveAll($shapes);
    header('Location: /index.php?msg=' . urlencode($message));
    exit;
}

$flashMessage = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP OOP Fiqur CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; color: #0f172a; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        input, select, button { padding: 8px; border-radius: 8px; border: 1px solid #cbd5e1; }
        button { background: #0ea5e9; color: #fff; border: none; cursor: pointer; }
        button.delete { background: #ef4444; }
        .msg { padding: 10px; margin-bottom: 12px; background: #dcfce7; border: 1px solid #22c55e; border-radius: 8px; }
        .shape-box { margin-top: 8px; border: 1px dashed #94a3b8; width: 700px; height: 380px; position: relative; background: #fff; }
        .shape { position: absolute; cursor: grab; user-select: none; touch-action: none; }
        .shape.dragging { cursor: grabbing; box-shadow: 0 0 0 2px #0ea5e9; }
        .circle { border-radius: 50%; }
        .square { border-radius: 4px; }
        .item { border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 12px; }
        small { color: #475569; }
    </style>
</head>
<body>
<h1>Fiqur Idareetmesi (PHP + OOP)</h1>

<?php if ($flashMessage !== ''): ?>
    <div class="msg"><?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="card">
    <h2>Yeni fiqur yarat</h2>
    <form method="post" class="row">
        <input type="hidden" name="action" value="create">
        <label>Nov:
            <select name="type">
                <option value="square">Kvadrat</option>
                <option value="circle">Daire</option>
            </select>
        </label>
        <label>X: <input type="number" name="x" value="30" required></label>
        <label>Y: <input type="number" name="y" value="30" required></label>
        <label>Olcu: <input type="number" name="size" value="50" min="5" required></label>
        <label>Reng: <input type="color" name="color" value="#3b82f6"></label>
        <button type="submit">Yarat</button>
    </form>
</div>

<div class="card">
    <h2>CRUD ve hereket</h2>
    <?php if (count($shapes) === 0): ?>
        <p>Hec bir fiqur yoxdur.</p>
    <?php else: ?>
        <?php foreach ($shapes as $shape): ?>
            <div class="item">
                <strong><?= htmlspecialchars($shape->getType(), ENT_QUOTES, 'UTF-8') ?></strong>
                <small>ID: <?= htmlspecialchars($shape->getId(), ENT_QUOTES, 'UTF-8') ?></small>

                <form method="post" class="row" style="margin-top:8px;">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($shape->getId(), ENT_QUOTES, 'UTF-8') ?>">
                    <label>X: <input type="number" name="x" value="<?= $shape->getX() ?>" required></label>
                    <label>Y: <input type="number" name="y" value="<?= $shape->getY() ?>" required></label>
                    <label>Olcu: <input type="number" name="size" min="5" value="<?= $shape->getSize() ?>" required></label>
                    <label>Reng: <input type="color" name="color" value="<?= htmlspecialchars($shape->getColor(), ENT_QUOTES, 'UTF-8') ?>"></label>
                    <button type="submit">Yenile (Update)</button>
                </form>

                <form method="post" class="row" style="margin-top:6px;">
                    <input type="hidden" name="action" value="move">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($shape->getId(), ENT_QUOTES, 'UTF-8') ?>">
                    <label>dX: <input type="number" name="dx" value="10" required></label>
                    <label>dY: <input type="number" name="dy" value="10" required></label>
                    <button type="submit">Hereket etdir</button>
                </form>

                <form method="post" style="margin-top:6px;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($shape->getId(), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="delete">Sil (Delete)</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Vizuallasdirma</h2>
    <div class="shape-box" id="shapeBox">
        <?php foreach ($shapes as $shape): ?>
            <div
                class="shape <?= htmlspecialchars($shape->getType(), ENT_QUOTES, 'UTF-8') ?>"
                data-id="<?= htmlspecialchars($shape->getId(), ENT_QUOTES, 'UTF-8') ?>"
                style="
                    left: <?= $shape->getX() ?>px;
                    top: <?= $shape->getY() ?>px;
                    width: <?= $shape->getSize() ?>px;
                    height: <?= $shape->getSize() ?>px;
                    background: <?= htmlspecialchars($shape->getColor(), ENT_QUOTES, 'UTF-8') ?>;
                "
            ></div>
        <?php endforeach; ?>
    </div>
</div>
<script>
    (function () {
        var box = document.getElementById('shapeBox');
        if (!box) {
            return;
        }

        var activeShape = null;
        var offsetX = 0;
        var offsetY = 0;

        function clamp(value, min, max) {
            return Math.max(min, Math.min(value, max));
        }

        function savePosition(id, x, y) {
            var formData = new FormData();
            formData.append('action', 'update_position');
            formData.append('id', id);
            formData.append('x', x);
            formData.append('y', y);

            fetch('/index.php', {
                method: 'POST',
                body: formData
            }).catch(function () {
                // Sessiz saxlayiriq, istifadəçi davam edə bilsin.
            });
        }

        box.querySelectorAll('.shape').forEach(function (shapeEl) {
            shapeEl.addEventListener('pointerdown', function (event) {
                activeShape = shapeEl;
                activeShape.classList.add('dragging');
                var rect = shapeEl.getBoundingClientRect();
                offsetX = event.clientX - rect.left;
                offsetY = event.clientY - rect.top;
                shapeEl.setPointerCapture(event.pointerId);
            });
        });

        box.addEventListener('pointermove', function (event) {
            if (!activeShape) {
                return;
            }

            var boxRect = box.getBoundingClientRect();
            var size = activeShape.offsetWidth;
            var nextX = event.clientX - boxRect.left - offsetX;
            var nextY = event.clientY - boxRect.top - offsetY;

            nextX = clamp(nextX, 0, box.clientWidth - size);
            nextY = clamp(nextY, 0, box.clientHeight - size);

            activeShape.style.left = nextX + 'px';
            activeShape.style.top = nextY + 'px';
        });

        function stopDrag() {
            if (!activeShape) {
                return;
            }

            var shapeId = activeShape.dataset.id;
            var finalX = parseFloat(activeShape.style.left) || 0;
            var finalY = parseFloat(activeShape.style.top) || 0;
            activeShape.classList.remove('dragging');
            activeShape = null;

            if (shapeId) {
                savePosition(shapeId, finalX, finalY);
            }
        }

        box.addEventListener('pointerup', stopDrag);
        box.addEventListener('pointercancel', stopDrag);
        box.addEventListener('pointerleave', function (event) {
            if (activeShape && event.buttons === 0) {
                stopDrag();
            }
        });
    })();
</script>
</body>
</html>
