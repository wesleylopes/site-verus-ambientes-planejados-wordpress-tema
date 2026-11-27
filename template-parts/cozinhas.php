<?php
$slugs=['cozinha-planejada-com-nichos-iluminados','cozinha-planejada-com-ilha-central'];
$published=[];
foreach($slugs as $slug){
 $project=get_page_by_path($slug,OBJECT,'verus_projeto');
 if($project && $project->post_status==='publish') $published[]=$project;
}
if(!$published)return;
?>
<aside class="vExamples"><h2>Veja essas escolhas em projetos da Verus</h2>
<?php foreach($published as $project): ?><p><a href="<?php echo esc_url(get_permalink($project)); ?>"><?php echo esc_html(get_the_title($project)); ?> →</a></p><?php endforeach; ?></aside>
