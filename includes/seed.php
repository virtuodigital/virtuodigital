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
        'hero_intro' => 'Book para directores de casting y agencias. Retratos, moda editorial y presencia frente a cámara, en un tono profesional.',
        'about_title' => 'Presentación',
        'about_body' => 'Joel trabaja como modelo y actor. Este book reúne sesiones de su portafolio público: editorial al atardecer, sastrería urbana, retrato a la hora dorada y blanco y negro.',
        'experience_intro' => 'Experiencia de muestra para reclutadores de talento. Cada crédito puede editarse, ordenarse u ocultarse desde el panel.',
        'contact_label' => 'Contacto para casting',
        'contact_value' => 'Solicita el book actualizado a través de su representación.',
        'footer_note' => 'Book profesional de Joel. Las fotografías pueden actualizarse desde el panel privado.',
        'stats_height' => '1.71 m',
        'stats_eyes' => 'Café',
        'stats_hair' => 'Castaño oscuro',
        'stats_base' => 'México',
    ];
    foreach ($settings as $key => $value) {
        $data->saveJoelSetting($key, $value);
    }

    $shoots = [
        ['Atardecer en La Paz', 'Sesión editorial junto al mar, con luz de atardecer.', '2026'],
        ['Sastrería urbana', 'Looks de calle y sastre, fotografiados en locación.', '2026'],
        ['Hora dorada', 'Retratos de moda con luz cálida.', '2026'],
        ['Blanco y negro', 'Serie de portafolio en blanco y negro.', '2026'],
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
        ['instagram/atardecer-01.webp', 'Atardecer junto al mar', 0],
        ['instagram/atardecer-02.webp', 'Mirada al horizonte', 0],
        ['instagram/atardecer-03.webp', 'Banca y luz cálida', 0],
        ['instagram/urbano-01.webp', 'Chamarra verde', 1],
        ['instagram/urbano-02.webp', 'Sentado frente al mural', 1],
        ['instagram/dorado-01.webp', 'Retrato con lentes', 2],
        ['instagram/dorado-02.webp', 'Perfil a la hora dorada', 2],
        ['instagram/bn-01.webp', 'Retrato en blanco y negro', 3],
        ['instagram/bn-02.webp', 'Espejo en blanco y negro', 3],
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
