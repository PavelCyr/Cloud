<?php
// app/Presenters/HomePresenter.php
namespace App\Presentation\Home;

use Nette\Application\UI\Presenter;
use App\Model\FileFacade;

class HomePresenter extends Presenter
{
    private $fileFacade;

    public function __construct()
    {
        parent::__construct();
    }

    public function injectFileFacade(FileFacade $fileFacade): void
    {
        $this->fileFacade = $fileFacade;
    }

    public function renderDefault(?int $parent = null): void
    {
        if (!$this->user->isLoggedIn()) {
            $this->redirect('Auth:login');
        }

        $this->template->files = $this->fileFacade->getUserFiles(
            $this->user->getId(),
            $parent
        );
        if(!$parent){
            $this->template->currentFolderName = "Top level";
        }else{
            $this->template->currentFolderName = $this->fileFacade->getFolderName($parent);
        }
        $this->template->parentFolder = $this->fileFacade->getParentFolder($parent);
        $this->template->currentFolder = $parent;
    }
}