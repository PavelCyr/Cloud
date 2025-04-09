<?php

declare(strict_types=1);

use Latte\Runtime as LR;

/** source: /home/pavel/projects/tretak/BrokenCloud/app/Presentation/Auth/login.latte */
final class Template_724111819a extends Latte\Runtime\Template
{
	public const Source = '/home/pavel/projects/tretak/BrokenCloud/app/Presentation/Auth/login.latte';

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
			foreach (array_intersect_key(['error' => '12, 20'], $this->params) as $ʟ_v => $ʟ_l) {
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

		echo '    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Login</div>
                <div class="card-body">
                    ';
		$form = $this->global->formsStack[] = $this->global->uiControl['loginForm'] /* line 7 */;
		Nette\Bridges\FormsLatte\Runtime::initializeForm($form);
		echo Nette\Bridges\FormsLatte\Runtime::renderFormBegin($form, []) /* line 7 */;
		echo '
                        <div class="mb-3">
                            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('email', $this->global)->getLabel()) /* line 9 */;
		echo '
                            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('email', $this->global)->getControl()->addAttributes(['class' => 'form-control']) /* line 10 */;
		echo "\n";
		if ($form['email']->errors) /* line 11 */ {
			echo '                                <div class="text-danger">';
			foreach ($form['email']->errors as $error) /* line 12 */ {
				echo LR\Filters::escapeHtmlText($error) /* line 12 */;

			}

			echo '</div>
';
		}
		echo '                        </div>
                        <div class="mb-3">
                            ';
		echo ($ʟ_label = Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getLabel()) /* line 16 */;
		echo '
                            ';
		echo Nette\Bridges\FormsLatte\Runtime::item('password', $this->global)->getControl()->addAttributes(['class' => 'form-control']) /* line 17 */;
		echo '
                        </div>
';
		if ($form->errors) /* line 19 */ {
			echo '                            <div class="alert alert-danger">';
			foreach ($form->errors as $error) /* line 20 */ {
				echo LR\Filters::escapeHtmlText($error) /* line 20 */;

			}

			echo '</div>
';
		}
		echo '                        <button type="submit" class="btn btn-primary">Login</button>
                    ';
		echo Nette\Bridges\FormsLatte\Runtime::renderFormEnd(array_pop($this->global->formsStack)) /* line 23 */;

		echo '
                </div>
            </div>
        </div>
    </div>
';
	}
}
