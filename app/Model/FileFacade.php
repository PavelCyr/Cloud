<?php

namespace App\Model;

use http\Exception\RuntimeException;
use Nette\Database\Context;
use Nette\FileNotFoundException;
use Nette\Http\FileUpload;
use Nette\Security\AuthenticationException;


final class FileManager
{
    private $database;

    public function __construct(Context $database)
    {
        $this->database = $database;
    }

    public function getAll(): \Nette\Database\Table\Selection
    {
        return $this->database->table('files');
    }

    public function insert(array $data): void
    {
        $this->database->table('files')->insert($data);
    }

    public function get(int $id): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('files')->get($id);
    }

    public function delete(int $id): void
    {
        $this->database->table('files')->where('id', $id)->delete();
    }
}


class FileFacade
{
    public function __construct(
        private FileManager $fileManager
    )
    {
    }

    public function getFolderName($id)
    {
        if (!$id) {
            return "Top level";
        }
        $folder = $this->fileManager->get($id);
        if ($folder['name']) {
            return $folder['name'];
        }
    }

    public function getParentFolder($id)
    {
        if (!$id) {
            return null;
        }
        $folder = $this->fileManager->get($id);
        if ($folder['parent_id']) {
            return $folder['parent_id'];
        }
        return null;
    }

    public function getUserFiles(int $userId, ?int $parentId = null): array
    {
        return $this->fileManager->getAll()
            ->where('user_id', $userId)
            ->where('parent_id', $parentId)
            ->order('type DESC') // Folders first
            ->fetchAll();
    }

    public function createFolder(int $userId, string $name, ?int $parentId = null): void
    {
        $this->fileManager->insert([
            'user_id' => $userId,
            'parent_id' => $parentId,
            'name' => $name,
            'type' => 'folder'
        ]);
    }

    public function uploadFile(int $userId, FileUpload $file, ?int $parentId = null): void
    {
        if (!$file->isOk()) {
            throw new \RuntimeException('File upload failed');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            throw new \RuntimeException('File size exceeds 10MB limit');
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!in_array($file->getContentType(), $allowedTypes, true)) {
            throw new \RuntimeException('Invalid file type');
        }

        $extension = strtolower(pathinfo($file->getName(), PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \RuntimeException('Invalid file extension');
        }

        $this->fileManager->insert([
            'user_id' => $userId,
            'parent_id' => $parentId,
            'name' => $file->getSanitizedName(),
            'type' => 'file',
            'content' => $file->getContents()
        ]);
    }

    public function delete(int $fileId, int $userId): void
    {
        $file = $this->fileManager->get($fileId);

        if (!$file || $file->user_id !== $userId) {
            throw new AuthenticationException("Unauthorized access");
        }

        if ($file->type === 'folder') {
            $this->deleteFolderContents($fileId, $userId);
        }

        $this->fileManager->get($fileId)->delete();
    }

    private function deleteFolderContents(int $folderId, int $userId): void
    {
        $children = $this->fileManager->getAll()
            ->where('parent_id', $folderId)
            ->where('user_id', $userId)
            ->fetchAll();

        foreach ($children as $child) {
            $this->delete($child->id, $userId);
        }
    }

    public function getFileForDownload(int $fileId, int $userId): \Nette\Database\Table\ActiveRow
    {
        $file = $this->fileManager->get($fileId);

        if (!$file) {
            throw new FileNotFoundException("File $fileId not found");
        }

        if ($file->user_id !== $userId) {
            throw new AuthenticationException("User $userId not authorized for file $fileId");
        }

        if ($file->type !== 'file') {
            throw new RuntimeException("Item $fileId is not a file");
        }

        if (empty($file->content)) {
            throw new RuntimeException("File $fileId has no content");
        }

        return $file;
    }
}
