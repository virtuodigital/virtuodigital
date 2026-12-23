<?php

declare(strict_types=1);

/**
 * Load placeholder gallery content once, using generated sample images.
 */
function seed_sample_content(Database $db, string $siteRoot): void
{
    $data = new SiteData($db);
    $jesusCount = $db->one('SELECT COUNT(*) AS total FROM jesus_images');
    if ((int) ($jesusCount['total'] ?? 0) === 0) {
        seed_jesus($db, $data, $siteRoot);
    }

    $joelCount = $db->one('SELECT COUNT(*) AS total FROM joel_photos');
    if ((int) ($joelCount['total'] ?? 0) === 0) {
        seed_joel($db, $data, $siteRoot);
    }
}

function seed_jesus(Database $db, SiteData $data, string $siteRoot): void
{
    $categories = [
        ['Paisaje', 'paisaje'],
        ['Arquitectura', 'arquitectura'],
        ['Naturaleza', 'naturaleza'],
        ['Bodegón', 'bodegon'],
        ['Ciudad', 'ciudad'],
    ];
    $categoryIds = [];
    $order = 1;
    foreach ($categories as [$name, $slug]) {
        $db->run(
            'INSERT INTO jesus_categories (name, slug, sort_order) VALUES (:name, :slug, :sort_order)',
            ['name' => $name, 'slug' => $slug, 'sort_order' => $order]
        );
        $categoryIds[$slug] = $db->lastId();
        $order++;
    }

    $images = [
        ['jesus-costa.jpg', 'Costa al atardecer', 'Luz dorada sobre el acantilado y el oleaje.', 'paisaje'],
        ['jesus-desierto.jpg', 'Patio de adobe', 'Sombras largas en un patio del desierto.', 'arquitectura'],
        ['jesus-bosque.jpg', 'Sendero con niebla', 'Pinos y niebla al amanecer.', 'naturaleza'],
        ['jesus-flores.jpg', 'Flores después de la lluvia', 'Detalle de flores silvestres con fondo suave.', 'naturaleza'],
        ['jesus-mercado.jpg', 'Cítricos en la mesa', 'Bodegón de fruta, barro y lino junto a la ventana.', 'bodegon'],
        ['jesus-noche.jpg', 'Calle mojada', 'Reflejos de faroles sobre el pavimento.', 'ciudad'],
    ];

    $processor = new ImageProcessor(uploads_dir('jesus'));
    $sort = 1;
    foreach ($images as [$file, $title, $caption, $slug]) {
        $stored = $processor->storeFromPath($siteRoot . '/seed/jesus/' . $file);
        $db->run(
            'INSERT INTO jesus_images
                (category_id, title, caption, filename, thumb_filename, width, height, bytes, sort_order, is_published, created_at)
             VALUES
                (:category_id, :title, :caption, :filename, :thumb_filename, :width, :height, :bytes, :sort_order, 1, :created_at)',
            [
                'category_id' => $categoryIds[$slug],
                'title' => $title,
                'caption' => $caption,
                'filename' => $stored['filename'],
                'thumb_filename' => $stored['thumb_filename'],
                'width' => $stored['width'],
                'height' => $stored['height'],
                'bytes' => $stored['bytes'],
                'sort_order' => $sort,
                'created_at' => gmdate('c'),
            ]
        );
        $sort++;
    }
}

function seed_joel(Database $db, SiteData $data, string $siteRoot): void
{
    $settings = [
        'hero_kicker' => 'Book profesional',
        'hero_title' => 'Joel',
        'hero_role' => 'Modelo y actor',
        'hero_intro' => 'Portafolio de muestra para directores de casting y agencias. Retratos, moda editorial y presencia escénica, siempre en un tono profesional.',
        'about_title' => 'Presentación',
        'about_body' => 'Joel trabaja frente a cámara y en escena. Este book reúne sesiones de muestra: retrato de agencia, moda de catálogo y trabajo actoral. El material real se actualiza desde el panel privado.',
        'experience_intro' => 'Experiencia de muestra para reclutadores de talento. Cada crédito puede editarse, ordenarse u ocultarse desde el panel.',
        'contact_label' => 'Contacto para casting',
        'contact_value' => 'Solicita el book actualizado a través de su representación.',
        'footer_note' => 'Material de muestra. Las fotografías de este sitio son imágenes generadas para el portafolio de demostración.',
        'stats_height' => '1.82 m',
        'stats_eyes' => 'Café',
        'stats_hair' => 'Castaño oscuro',
        'stats_base' => 'México',
    ];
    foreach ($settings as $key => $value) {
        $data->saveJoelSetting($key, $value);
    }

    $shoots = [
        ['Retrato de agencia', 'Headshot y retrato de estudio para casting.', '2026'],
        ['Catálogo y editorial', 'Moda de sastre y looks de día, pensados para book comercial.', '2026'],
        ['Escena y comercial', 'Presencia actoral y lifestyle profesional.', '2025'],
    ];
    $shootIds = [];
    $order = 1;
    foreach ($shoots as [$title, $summary, $year]) {
        $db->run(
            'INSERT INTO joel_shoots (title, summary, year, sort_order, is_published)
             VALUES (:title, :summary, :year, :sort_order, 1)',
            ['title' => $title, 'summary' => $summary, 'year' => $year, 'sort_order' => $order]
        );
        $shootIds[] = $db->lastId();
        $order++;
    }

    $photos = [
        ['joel-retrato.jpg', 'Retrato de estudio', 0],
        ['joel-teatro.jpg', 'Retrato escénico', 0],
        ['joel-traje.jpg', 'Traje de catálogo', 1],
        ['joel-lino.jpg', 'Look de lino', 1],
        ['joel-abrigo.jpg', 'Abrigo editorial', 1],
        ['joel-guion.jpg', 'Lectura de guion', 2],
    ];

    $processor = new ImageProcessor(uploads_dir('joel'));
    $sort = 1;
    foreach ($photos as [$file, $title, $shootIndex]) {
        $stored = $processor->storeFromPath($siteRoot . '/seed/joel/' . $file);
        $db->run(
            'INSERT INTO joel_photos
                (shoot_id, title, filename, thumb_filename, width, height, bytes, sort_order, is_published, created_at)
             VALUES
                (:shoot_id, :title, :filename, :thumb_filename, :width, :height, :bytes, :sort_order, 1, :created_at)',
            [
                'shoot_id' => $shootIds[$shootIndex],
                'title' => $title,
                'filename' => $stored['filename'],
                'thumb_filename' => $stored['thumb_filename'],
                'width' => $stored['width'],
                'height' => $stored['height'],
                'bytes' => $stored['bytes'],
                'sort_order' => $sort,
                'created_at' => gmdate('c'),
            ]
        );
        $sort++;
    }

    $experience = [
        ['teatro', 'Montaje de muestra: La casa', 'Compañía de taller', '2025', 'Papel secundario en un montaje escolar de muestra.'],
        ['comercial', 'Spot de muestra: Café de la mañana', 'Producción independiente', '2025', 'Presencia frente a cámara en una pieza comercial de demostración.'],
        ['pasarela', 'Pasarela de muestra', 'Muestra de moda local', '2024', 'Presentación de looks de sastre en pasarela.'],
        ['formacion', 'Taller de actuación frente a cámara', 'Estudio de formación', '2024', 'Trabajo de escena, voz y continuidad para casting.'],
    ];
    $sort = 1;
    foreach ($experience as [$kind, $title, $organization, $year, $detail]) {
        $db->run(
            'INSERT INTO joel_experience (kind, title, organization, year, detail, sort_order, is_published)
             VALUES (:kind, :title, :organization, :year, :detail, :sort_order, 1)',
            [
                'kind' => $kind,
                'title' => $title,
                'organization' => $organization,
                'year' => $year,
                'detail' => $detail,
                'sort_order' => $sort,
            ]
        );
        $sort++;
    }
}
