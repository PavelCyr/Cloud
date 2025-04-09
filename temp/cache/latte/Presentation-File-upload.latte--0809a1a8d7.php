<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: /home/pavel/projects/tretak/BrokenCloud/app/Presentation/File/upload.latte */
final class Template_0809a1a8d7 extends Latte\Runtime\Template
{
	public const Source = '/home/pavel/projects/tretak/BrokenCloud/app/Presentation/File/upload.latte';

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


	/** {block content} on line 1 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Upload Files</div>
                <div class="card-body">
                    <form action="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('File:upload', [$currentFolder])) /* line 7 */;
		echo '" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Select files:</label>
                            <input type="file" name="files[]" multiple class="form-control" required>
                            <div class="form-text">Max file size: 10MB</div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-2"></i>Upload Files
                        </button>

                        <a href="';
		echo LR\Filters::escapeHtmlAttr($this->global->uiControl->link('Home:', [$currentFolder])) /* line 18 */;
		echo '" class="btn btn-outline-secondary ms-2">
                            Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
';
	}
}
