<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="screen-reader-text"><?php esc_html_e('Search for:', 'digital-judo-cyber'); ?></span>
        <input type="search" class="search-field" placeholder="<?php esc_attr_e('Search guides', 'digital-judo-cyber'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s">
    </label>
    <button type="submit"><?php esc_html_e('Search', 'digital-judo-cyber'); ?></button>
</form>
