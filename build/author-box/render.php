<?php
if ( ! post_type_supports( get_post_type(), 'author' ) ) {
    return;
}
$author_id = get_post_field( 'post_author', get_the_ID() );
if ( !$author_id ) {
    return;
}
$pronouns = get_user_meta( $author_id, 'pronouns', true );
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?>
    <?php if ( $pronouns ) : ?>
    <span class="author-box__pronouns">(<?php echo esc_html($pronouns ); ?>)</span>
<?php endif; ?>
</div>