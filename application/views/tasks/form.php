<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $task ? 'Edit Task' : 'New Task'; ?></title>
	<style>
		body { font-family: system-ui, -apple-system, sans-serif; max-width: 560px; margin: 40px auto; padding: 0 16px; color: #1f2937; }
		.field { margin-bottom: 16px; }
		label { display: block; font-weight: 600; margin-bottom: 6px; }
		input[type="text"], textarea, select { width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
		.errors { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
		.actions { display: flex; gap: 10px; }
		.btn { padding: 9px 16px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
		.btn-primary { background: #2563eb; color: #fff; }
		.btn-secondary { background: #e5e7eb; color: #111827; }
	</style>
</head>
<body>
	<h1><?php echo $task ? 'Edit Task' : 'Create Task'; ?></h1>

	<?php if (validation_errors()): ?>
		<div class="errors"><?php echo validation_errors(); ?></div>
	<?php endif; ?>

	<form method="post" action="<?php echo $action; ?>">
		<div class="field">
			<label for="title">Title</label>
			<input type="text" id="title" name="title" value="<?php echo set_value('title', $task ? $task->title : ''); ?>" required>
		</div>

		<div class="field">
			<label for="description">Description</label>
			<textarea id="description" name="description" rows="3"><?php echo set_value('description', $task ? $task->description : ''); ?></textarea>
		</div>

		<div class="field">
			<label for="status">Status</label>
			<?php $current_status = set_value('status', $task ? $task->status : 'pending'); ?>
			<select id="status" name="status">
				<option value="pending" <?php echo $current_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
				<option value="completed" <?php echo $current_status === 'completed' ? 'selected' : ''; ?>>Completed</option>
			</select>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary"><?php echo $task ? 'Update' : 'Create'; ?></button>
			<a href="<?php echo site_url('tasks'); ?>" class="btn btn-secondary">Cancel</a>
		</div>
	</form>
</body>
</html>
