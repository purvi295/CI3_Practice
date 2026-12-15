<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CI3 Docker CRUD - Tasks</title>
	<style>
		body { font-family: system-ui, -apple-system, sans-serif; max-width: 820px; margin: 40px auto; padding: 0 16px; color: #1f2937; }
		.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
		.btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; }
		.btn-primary { background: #2563eb; color: #fff; }
		.btn-edit { background: #f3f4f6; color: #111827; }
		.btn-delete { background: #fee2e2; color: #991b1b; }
		table { width: 100%; border-collapse: collapse; }
		th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e5e7eb; }
		.badge { padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
		.badge-pending { background: #fef3c7; color: #92400e; }
		.badge-completed { background: #d1fae5; color: #065f46; }
	</style>
</head>
<body>
	<div class="header">
		<h1>Tasks (CI3 + Docker + MySQL)</h1>
		<a class="btn btn-primary" href="<?php echo site_url('tasks/create'); ?>">+ New Task</a>
	</div>

	<?php if (empty($tasks)): ?>
		<p>No tasks yet. Click <strong>+ New Task</strong> to add one.</p>
	<?php else: ?>
		<table>
			<thead>
				<tr>
					<th>ID</th>
					<th>Title</th>
					<th>Description</th>
					<th>Status</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($tasks as $task): ?>
					<tr>
						<td><?php echo (int) $task->id; ?></td>
						<td><?php echo html_escape($task->title); ?></td>
						<td><?php echo html_escape($task->description); ?></td>
						<td>
							<span class="badge <?php echo $task->status === 'completed' ? 'badge-completed' : 'badge-pending'; ?>">
								<?php echo html_escape($task->status); ?>
							</span>
						</td>
						<td>
							<a class="btn btn-edit" href="<?php echo site_url('tasks/edit/' . $task->id); ?>">Edit</a>
							<a class="btn btn-delete" href="<?php echo site_url('tasks/delete/' . $task->id); ?>" onclick="return confirm('Delete this task?');">Delete</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</body>
</html>
