<?php
if ( $attributes['authorType'] === 'guest' ) {
    $name     = $attributes['guestName'];
    $pronouns = $attributes['guestPronouns'];
    $bio      = $attributes['guestBio'];
    $avatar   = '';   // een gast heeft (nog) geen foto
} else {
    // dit is je bestaande code, alleen iets anders geordend
    if ( ! post_type_supports( get_post_type(), 'author' ) ) {
        return;
    }
    $author_id = get_post_field( 'post_author', get_the_ID() );
    if ( ! $author_id ) {
        return;
    }
    $name     = get_the_author_meta( 'display_name', $author_id );
    $pronouns = get_user_meta( $author_id, 'pronouns', true );
    $bio      = get_the_author_meta( 'description', $author_id );
    $avatar   = get_avatar( $author_id, 96, '', '' );
}

if ( ! $name ) {
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo $avatar; ?>
    <div class="author-box__text">
        <p class="author-box__name"><?php echo esc_html($name); ?>
            <?php if ($pronouns) : ?>
                <span class="author-box__pronouns">(<?php echo esc_html($pronouns); ?>)</span>
            <?php endif; ?>
        </p>
        <?php if ($bio) : ?>
            <p class="author-box__bio"><?php echo esc_html($bio); ?></p>
        <?php endif; ?>
    </div>
</div>