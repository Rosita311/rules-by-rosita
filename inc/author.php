<?php
function rules_by_rosita_author_box($user)
{
    $pronouns = get_user_meta($user->ID, 'pronouns', true);
?>
    <h2>Over de auteur</h2>
    <table class="form-table">
        <tr>
            <th>
                <label for="pronouns">Voornaamwoorden</label>
            </th>
            <td>
                <input class="regular-text" type="text" name="pronouns" id="pronouns" value="<?php echo esc_attr($pronouns); ?>">
                <p class="description">Bijvoorbeeld zij/haar, hij/hem of hen/die. Laat leeg als je dit niet wilt tonen.</p>
            </td>
        </tr>
    </table>
<?php
}
add_action('show_user_profile', 'rules_by_rosita_author_box');
add_action('edit_user_profile', 'rules_by_rosita_author_box');

function rules_by_rosita_save_pronouns($user_id)
{
    if (!current_user_can('edit_user', $user_id)) {
        return;
    }
    $pronouns = sanitize_text_field(wp_unslash($_POST['pronouns']));
    update_user_meta($user_id, 'pronouns', $pronouns);
}
add_action('personal_options_update', 'rules_by_rosita_save_pronouns');
add_action('edit_user_profile_update', 'rules_by_rosita_save_pronouns');

function rules_by_rosita_register_blocks() {
    register_block_type( get_template_directory() . '/build/author-box' );
}
add_action( 'init', 'rules_by_rosita_register_blocks' );
