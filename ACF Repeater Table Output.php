<!--
r_subject_&_results = ACF Repeater
r_subject = Field 1
r_result = Field 2
-->

<!-- repeater fields table output-->
<?php


$i = 0;

if( have_rows('r_subject_&_results') ): ?>

	<table ID="r-table">
      
      <tr><th>Subject</th><th>Result</th></tr>
      
	<?php while( have_rows('r_subject_&_results') ): the_row(); $i++;
   
		$post = get_sub_field('r_subject'); 
		
		if( empty($post) )
		{
			continue;
		}
	
		setup_postdata( $post );
   
		?>
        
		<?php if( $i == 1 ): ?>
			

<tr>
  <?php endif; ?>
		
<td><?php the_sub_field('r_subject'); ?></td>
<td><?php the_sub_field('r_result'); ?></td>

      </tr>
      
      <?php if( $i == 2 ): $i = 0; ?>

      
      <?php endif; ?>
		
  <?php endwhile; ?>  
  
  <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
         
<?php endif; ?>
</table>

