<h6>Liste des séries</h6>
<section class="list">
<?php
foreach($tvshow as $show){
	echo "<article>";
	echo "<header class='short-text'>";
	echo anchor("","{$show->name}");
	echo "</header>";
	echo '<img src="data:image/jpeg;base64,'.base64_encode($show->jpeg).'" />';
	echo "<footer class='short-text'>{$show->nb} saisons</footer>";
	echo "</article>";
}
?>
<a href="<?php echo site_url('series/index/' . $show->id); ?>">
    <h3><?php echo htmlspecialchars($show->title); ?></h3>
</a>


</section>
