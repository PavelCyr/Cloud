<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: /home/pavel/projects/tretak/BrokenCloud/app/Presentation/@layout.latte */
final class Template_354547ff6e extends Latte\Runtime\Template
{
	public const Source = '/home/pavel/projects/tretak/BrokenCloud/app/Presentation/@layout.latte';


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		if ($this->global->snippetDriver?->renderSnippets($this->blocks[self::LayerSnippet], $this->params)) {
			return;
		}

		echo '<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>shitCloud</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
	<div class="container-fluid">
		<a class="navbar-brand" href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Home:')) /* line 13 */;
		echo '">shitCloud</a>
		<div class="d-flex">
';
		if ($user->isLoggedIn()) /* line 15 */ {
			echo '				<a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('File:upload', [$currentFolder])) /* line 16 */;
			echo '" class="btn btn-sm btn-success me-2">Upload</a>
				<a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Auth:logout')) /* line 17 */;
			echo '" class="btn btn-sm btn-danger">Logout</a>
';
		} else /* line 18 */ {
			echo '				<a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Auth:login')) /* line 19 */;
			echo '" class="btn btn-sm btn-primary me-2">Login</a>
				<a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Auth:register')) /* line 20 */;
			echo '" class="btn btn-sm btn-outline-primary">Register</a>
';
		}
		echo '		</div>
	</div>
</nav>

<div class="container mt-4">
';
		$this->renderBlock('content', [], 'html') /* line 27 */;
		echo '</div>

<script>
	document.addEventListener(\'DOMContentLoaded\', () => {
		document.querySelectorAll(\'[data-confirm]\').forEach(element => {
			element.addEventListener(\'click\', (e) => {
				if (!confirm(element.dataset.confirm)) {
					e.preventDefault();
				}
			});
		});
	});
</script>
</body>
</html>';
	}
}
