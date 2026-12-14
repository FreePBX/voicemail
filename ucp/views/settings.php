<div id="settings">
	<ul class="nav nav-tabs">
		<?php foreach ($tabcontent as $id => $data) { ?>
			<li class="nav-item"><a class="nav-link <?php echo $id == 'vmsettings' ? 'active' : ''?>" href="#vm-<?php echo $id?>" data-bs-toggle="tab"><?php echo $data['name']?></a></li>
		<?php } ?>
	</ul>
	<div class="tab-content">
		<?php foreach ($tabcontent as $id => $data) { ?>
			<div class="tab-pane fade <?php echo $id == 'vmsettings' ? 'show active' : ''?>" id="vm-<?php echo $id?>">
				<?php echo $data['content']; ?>
			</div>
		<?php } ?>
	</div>
</div>
