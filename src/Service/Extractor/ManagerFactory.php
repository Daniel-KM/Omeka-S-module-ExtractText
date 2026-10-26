<?php
namespace ExtractText\Service\Extractor;

use ExtractText\Extractor\Manager;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ManagerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        $config = $services->get('Config');
        return new Manager($services, $config['extract_text_extractors']);
    }
}
