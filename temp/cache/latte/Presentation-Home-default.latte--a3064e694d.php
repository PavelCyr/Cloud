<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: /home/pavel/projects/tretak/BrokenCloud/app/Presentation/Home/default.latte */
final class Template_a3064e694d extends Latte\Runtime\Template
{
	public const Source = '/home/pavel/projects/tretak/BrokenCloud/app/Presentation/Home/default.latte';

	public const Blocks = [
		['content' => 'blockContent'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		if ($this->global->snippetDriver?->renderSnippets($this->blocks[self::LayerSnippet], $this->params)) {
			return;
		}

		$this->renderBlock('content', get_defined_vars()) /* line 1 */;
	}


	public function prepare(): array
	{
		extract($this->params);

		if (!$this->getReferringTemplate() || $this->getReferenceType() === 'extends') {
			foreach (array_intersect_key(['file' => '18'], $this->params) as $ʟ_v => $ʟ_l) {
				trigger_error("Variable \$$ʟ_v overwritten in foreach on line $ʟ_l");
			}
		}
		return get_defined_vars();
	}


	/** {block content} on line 1 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '    <div class="d-flex justify-content-between mb-4">
        <h3>Your Files</h3>
        <form action="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('File:createFolder', [$currentFolder])) /* line 4 */;
		echo '" method="post" class="d-flex gap-2">
            <input type="text" name="name" placeholder="New folder name" class="form-control" required>
            <button type="submit" class="btn btn-primary">Create Folder</button>
        </form>
    </div>

    <div class="list-group">
        ';
		echo LR\Filters::escapeHtmlText($currentFolderName) /* line 11 */;
		echo "\n";
		if ($currentFolder !== null) /* line 12 */ {
			echo '            <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Home:', [$parentFolder])) /* line 13 */;
			echo '" class="list-group-item list-group-item-action">
                📁 .. (Parent Folder)
            </a>
';
		}
		echo "\n";
		foreach ($files as $file) /* line 18 */ {
			echo '            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
';
			if ($file->type === 'folder') /* line 21 */ {
				echo '                        📁 <a href="';
				echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Home:', [$file->id])) /* line 22 */;
				echo '">';
				echo LR\Filters::escapeHtmlText($file->name) /* line 22 */;
				echo '</a>
';
			} else /* line 23 */ {
				echo '                        📄 ';
				echo LR\Filters::escapeHtmlText($file->name) /* line 24 */;
				echo "\n";
			}
			echo '                </div>
                <div class="btn-group">
';
			if ($file->type === 'file') /* line 28 */ {
				echo '                        <a href="';
				echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('File:download', [$file->id])) /* line 29 */;
				echo '" class="btn btn-primary">Download</a>
';
			}
			echo '                    <a href="';
			echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('File:delete', [$file->id])) /* line 31 */;
			echo '" class="btn btn-sm btn-danger"
                       data-confirm="Are you sure you want to delete this ';
			if ($file->type === 'folder') /* line 32 */ {
				echo 'folder and all its contents';
			} else /* line 32 */ {
				echo 'file';
			}
			echo '?">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>
            </div>
';

		}

		echo '    </div>
';
	}
}
