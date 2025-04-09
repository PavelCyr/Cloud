<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: /home/pavel/projects/tretak/BrokenCloud/app/Presentation/Auth/register.latte */
final class Template_7b2154d5a3 extends Latte\Runtime\Template
{
	public const Source = '/home/pavel/projects/tretak/BrokenCloud/app/Presentation/Auth/register.latte';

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
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Register</div>
                <div class="card-body">
                    ';
		$form = $this->global->formsStack[] = $this->global->uiControl['registerForm'] /* line 7 */;
		Nette\Bridges\FormsLatte\Runtime::initializeForm($form);
		echo Nette\Bridges\FormsLatte\Runtime::renderFormBegin($form, []) /* line 7 */;
		echo '
                        <div class="mb-3">
                            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('email', $this->global)->getLabel()) /* line 9 */;
		echo '
                            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('email', $this->global)->getControl()->addAttributes(['class' => 'form-control']) /* line 10 */;
		echo '
                        </div>
                        <div class="mb-3">
                            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getLabel()) /* line 13 */;
		echo '
                            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getControl()->addAttributes(['class' => 'form-control']) /* line 14 */;
		echo '
                        </div>
                        <button type="submit" class="btn btn-primary">Register</button>
                    ';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormEnd(array_pop($this->global->formsStack)) /* line 17 */;

		echo '
                </div>
            </div>
        </div>
    </div>
';
	}
}
