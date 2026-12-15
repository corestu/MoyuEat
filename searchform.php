<?php
/**
 * @package kuaieat
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-kuaieat-search>
	<input type="hidden" name="post_type" value="kuaieat_record">
	<label class="screen-reader-text" for="search-field">搜索记录</label>
	<input id="search-field" class="field" type="search" name="s" value="<?php echo is_search() ? esc_attr( get_search_query( false ) ) : ''; ?>" placeholder="搜菜名、店名、地点或标签" required>
	<button class="btn-doodle btn-doodle--sm" type="submit">搜索</button>
</form>
