<?php
$author_id = get_post_field( 'post_author', get_the_ID() );
?>

<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?>
</div>