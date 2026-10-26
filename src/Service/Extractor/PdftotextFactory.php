<?php
namespace ExtractText\Service\Extractor;

use ExtractText\Extractor\Pdftotext;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class PdftotextFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        return new Pdftotext($services->get('Omeka\Cli'));
    }
}
