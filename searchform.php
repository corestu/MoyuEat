<?php
/**
 * @package kuaieat
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="search-field">搜索记录</label>
	<input id="search-field" class="field" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="搜菜名、地点、随记…">
	<button class="btn-doodle btn-doodle--sm" type="submit">搜一下</button>
</form>
