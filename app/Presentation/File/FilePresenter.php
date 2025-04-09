<?php

namespace App\Presentation\File;

use Nette\Application\UI\Presenter;
use App\Model\FileFacade;

class FilePresenter extends Presenter
{
    private $fileFacade;

    public function injectFileFacade(FileFacade $fileFacade): void
    {
        $this->fileFacade = $fileFacade;
    }

    public function actionUpload(?int $parent = null): void
    {
        $this->template->currentFolder = $parent;
        if (!$this->user->isLoggedIn()) {
            $this->redirect('Auth:login');
        }

        if ($this->request->isMethod('POST')) {
            try {
                /** @var FileUpload[] $files */
                $files = $this->request->getFiles()['files'] ?? [];

                foreach ($files as $file) {
                    if ($file->isOk() && $file->hasFile()) {
                        $this->fileFacade->uploadFile(
                            $this->user->getId(),
                            $file,
                            $parent
                        );
                    }
                }

                $this->flashMessage('Files uploaded successfully', 'success');
            } catch (\Exception $e) {
                $this->flashMessage('Upload failed: ' . $e->getMessage(), 'danger');
            }

            $this->redirect('Home:', ['parent' => $parent]);
        }
    }

    public function actionCreateFolder(int $parent = null): void
    {
        $name = $this->request->getPost('name');
        if ($name) {
            $this->fileFacade->createFolder(
                $this->user->getId(),
                $name,
                $parent
            );
        }
        $this->redirect('Home:', $parent);
    }

    public function actionDelete(int $id): void
    {
        if (!$this->user->isLoggedIn()) {
            $this->redirect('Auth:login');
        }

        try {
            $this->fileFacade->delete($id, $this->user->getId());
            $this->flashMessage('Item deleted successfully', 'success');
        } catch (\Exception $e) {
            $this->flashMessage('Delete failed: ' . $e->getMessage(), 'danger');
        }

        $this->redirect('Home:');
    }

    public function actionDownload(int $id): void
    {
        if (!$this->user->isLoggedIn()) {
            $this->redirect('Auth:login');
        }

        try {
            $file = $this->fileFacade->getFileForDownload($id, $this->user->getId());

            bdump($file->content);
            bdump($file->name);
            bdump($this->getMimeType($file->name));

            $response = new \Nette\Application\Responses\FileResponse(
                $file->content,
                $file->name,
                $this->getMimeType($file->name),
                forceDownload: true
            );

            $this->sendResponse($response);
        } catch (\Exception $e) {
            $this->flashMessage('Error: ' . $e->getMessage(), 'danger');
            $this->redirect('Home:default');
        }
    }

    private function getMimeType(string $filename): string
    {
        $mimeTypes = [
            'txt' => 'text/plain',
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return $mimeTypes[$ext] ?? 'application/octet-stream';
    }
}