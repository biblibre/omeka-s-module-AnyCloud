<?php

namespace AnyCloud\Service\File\Store;

use AzureOss\Storage\Blob\BlobServiceClient;
use AzureOss\Storage\BlobFlysystem\AzureBlobStorageAdapter;
use League\Flysystem\FilesystemAdapter;

class AzureFactory extends AbstractFlysystemFactory
{
    protected function getConfigKey(): string
    {
        return 'azure';
    }

    protected function getFilesystemAdapter(array $config): FilesystemAdapter
    {
        // EndpointSuffix is required by azure-oss (the former Microsoft SDK
        // defaulted to core.windows.net).
        $connectionString = sprintf(
            'DefaultEndpointsProtocol=https;AccountName=%s;AccountKey=%s;EndpointSuffix=core.windows.net',
            $config['account_name'],
            $config['account_key']
        );
        $containerClient = BlobServiceClient::fromConnectionString($connectionString)
            ->getContainerClient($config['container_name']);

        // As with the former adapter, public URLs are plain blob URLs, not
        // SAS URLs: the container is expected to allow public read access.
        return new AzureBlobStorageAdapter($containerClient, isPublicContainer: true);
    }
}
