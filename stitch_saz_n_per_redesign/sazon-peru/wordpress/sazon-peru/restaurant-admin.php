<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
    add_menu_page( 'Restaurant Hours', 'Restaurant Hours', 'edit_others_pages', 'sazon-hours', 'sazon_hours_screen', 'dashicons-clock' );
    $menu_screen = add_menu_page( 'Food Menu', 'Food Menu', 'edit_others_pages', 'sazon-menu', 'sazon_menu_screen', 'dashicons-carrot' );
    add_action( 'load-' . $menu_screen, function () {
        wp_enqueue_script( 'sazon-menu-admin', get_theme_file_uri( 'assets/menu-admin.js' ), [], '1.0.0', true );
    } );
} );

function sazon_admin_header( $title ) {
    if ( ! current_user_can( 'edit_others_pages' ) ) {
        wp_die( 'You do not have permission to edit restaurant content.' );
    }

    echo '<div class="wrap"><h1>' . esc_html( $title ) . '</h1>';
    if ( isset( $_GET['saved'] ) && $_GET['saved'] === '1' ) {
        echo '<div class="notice notice-success"><p>Published.</p></div>';
    }
}

function sazon_hours_screen() {
    sazon_admin_header( 'Restaurant Hours' );
    ?>
    <p>Enter the hours for each day, or enter Closed.</p>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="sazon_save_hours">
        <?php wp_nonce_field( 'sazon_save_hours' ); ?>
        <table class="form-table" role="presentation">
            <?php foreach ( sazon_hours() as $day => $value ) : ?>
                <tr>
                    <th scope="row"><label for="hours-<?php echo esc_attr( $day ); ?>"><?php echo esc_html( $day ); ?></label></th>
                    <td><input class="regular-text" id="hours-<?php echo esc_attr( $day ); ?>" name="hours[<?php echo esc_attr( $day ); ?>]" value="<?php echo esc_attr( $value ); ?>" required></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php submit_button( 'Publish hours' ); ?>
    </form>
    <p><a href="<?php echo esc_url( home_url( '/' ) . '#visit' ); ?>">View restaurant hours</a></p>
    </div>
    <?php
}

add_action( 'admin_post_sazon_save_hours', function () {
    if ( ! current_user_can( 'edit_others_pages' ) ) {
        wp_die( 'You do not have permission to edit restaurant hours.', '', [ 'response' => 403 ] );
    }
    check_admin_referer( 'sazon_save_hours' );

    $submitted = isset( $_POST['hours'] ) && is_array( $_POST['hours'] ) ? wp_unslash( $_POST['hours'] ) : [];
    $hours = [];
    foreach ( array_keys( sazon_hours() ) as $day ) {
        $value = isset( $submitted[$day] ) && is_string( $submitted[$day] ) ? sanitize_text_field( $submitted[$day] ) : '';
        if ( $value === '' ) {
            wp_die( 'Enter hours or Closed for every day, then try again.', '', [ 'back_link' => true, 'response' => 400 ] );
        }
        $hours[$day] = $value;
    }

    update_option( 'sazon_hours', $hours );
    wp_safe_redirect( admin_url( 'admin.php?page=sazon-hours&saved=1' ) );
    exit;
} );

function sazon_dish_fields( $dish ) {
    ?>
    <fieldset class="card" data-dish>
        <legend>Dish</legend>
        <p><label>Dish name<br><input class="regular-text" data-field="name" value="<?php echo esc_attr( $dish['name'] ); ?>" required></label></p>
        <p><label>English description<br><textarea class="large-text" rows="2" data-field="en"><?php echo esc_textarea( $dish['en'] ); ?></textarea></label></p>
        <p><label>Descripción en español<br><textarea class="large-text" rows="2" data-field="es"><?php echo esc_textarea( $dish['es'] ); ?></textarea></label></p>
        <p><label>Price (optional)<br><input type="text" data-field="price" value="<?php echo esc_attr( $dish['price'] ); ?>" placeholder="$15.00"></label></p>
        <p>
            <button type="button" class="button" data-move-up>Move up</button>
            <button type="button" class="button" data-move-down>Move down</button>
            <button type="button" class="button" data-remove>Remove dish</button>
        </p>
    </fieldset>
    <?php
}

function sazon_menu_screen() {
    sazon_admin_header( 'Food Menu' );
    $menu = sazon_menu();
    ?>
    <p>Make changes, then select Publish menu. If you leave one description blank, the other will appear in both versions.</p>
    <noscript><p>Enable JavaScript to edit the food menu.</p></noscript>
    <form id="sazon-menu-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
        <input type="hidden" name="action" value="sazon_save_menu">
        <input type="hidden" name="menu_data">
        <?php wp_nonce_field( 'sazon_save_menu' ); ?>
        <?php foreach ( sazon_categories() as $category => $label ) : ?>
            <section data-menu-category="<?php echo esc_attr( $category ); ?>">
                <h2><?php echo esc_html( $label ); ?></h2>
                <div data-dishes>
                    <?php foreach ( $menu[$category] as $dish ) {
                        sazon_dish_fields( $dish );
                    } ?>
                </div>
                <p><button type="button" class="button" data-add>Add dish</button></p>
            </section>
        <?php endforeach; ?>
        <?php submit_button( 'Publish menu' ); ?>
    </form>
    <template id="sazon-dish-fields">
        <?php sazon_dish_fields( [ 'name' => '', 'en' => '', 'es' => '', 'price' => '' ] ); ?>
    </template>
    <p><a href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">View the food menu</a></p>
    </div>
    <?php
}

add_action( 'admin_post_sazon_save_menu', function () {
    if ( ! current_user_can( 'edit_others_pages' ) ) {
        wp_die( 'You do not have permission to edit the food menu.', '', [ 'response' => 403 ] );
    }
    check_admin_referer( 'sazon_save_menu' );

    $submitted = isset( $_POST['menu_data'] ) && is_string( $_POST['menu_data'] )
        ? json_decode( wp_unslash( $_POST['menu_data'] ), true )
        : null;
    $menu = [];

    foreach ( sazon_categories() as $category => $label ) {
        if ( ! is_array( $submitted[$category] ?? null ) ) {
            wp_die( 'The menu could not be read. Go back and try publishing again.', '', [ 'back_link' => true, 'response' => 400 ] );
        }
        $menu[$category] = [];
        foreach ( $submitted[$category] as $row ) {
            $dish = [];
            foreach ( [ 'name', 'en', 'es', 'price' ] as $field ) {
                $dish[$field] = is_string( $row[$field] ?? null ) ? sanitize_text_field( $row[$field] ) : '';
            }
            if ( $dish['name'] === '' ) {
                wp_die( 'Every dish needs a name. Go back and fill in the missing name.', '', [ 'back_link' => true, 'response' => 400 ] );
            }
            $menu[$category][] = $dish;
        }
    }

    update_option( 'sazon_menu', $menu );
    wp_safe_redirect( admin_url( 'admin.php?page=sazon-menu&saved=1' ) );
    exit;
} );
