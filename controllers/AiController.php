<?php

namespace controllers;

use Rubix\ML\Datasets\Labeled;
use Rubix\ML\NeuralNet\Backpropagation;
use Rubix\ML\NeuralNet\Layers\Dense;
use Rubix\ML\NeuralNet\Layers\Dropout;
use Rubix\ML\NeuralNet\ActivationFunctions\ReLU;
use Rubix\ML\NeuralNet\ActivationFunctions\Softmax;
use Rubix\ML\NeuralNet\Optimizers\Adam;
use Rubix\ML\Transformers\TextNormalizer;
use Rubix\ML\Transformers\WordTokenizer;
use Rubix\ML\Transformers\TfIdfTransformer;
use Rubix\ML\PersistentModel;
use Rubix\ML\Persisters\Filesystem;

class AiController extends Controller
{
    protected string $modelPath;
    protected int $vectorSize = 300;

    public function __construct()
    {
        $this->modelPath = __DIR__ . '/../../storage/ai_model.rbx';
    }

    /**
     * Центральна точка керування AI-модулем
     */
    public function indexAction()
    {
        $this->set([
            'model_exists' => file_exists($this->modelPath),
        ]);
    }

    /**
     * Повний цикл навчання нейронної мережі
     */
    public function trainAction()
    {
        $dataset = $this->buildDataset();
        $this->applyPreprocessing($dataset);

        $network = $this->buildNetwork();
        $network->train($dataset);

        $this->persistModel($network);
        $this->storeTrainingMetadata($dataset);
    }

    /**
     * Побудова навчального датасету з БД
     */
    protected function buildDataset(): Labeled
    {
        $rows = \R::getAll("
            SELECT complaint, sentiment
            FROM appointments
            WHERE complaint IS NOT NULL
              AND sentiment IS NOT NULL
        ");

        if (count($rows) < 50) {
            throw new \RuntimeException('Недостатній обсяг навчальних даних');
        }

        $samples = [];
        $labels  = [];

        foreach ($rows as $row) {
            $samples[] = $row['complaint'];
            $labels[]  = $row['sentiment'];
        }

        return new Labeled($samples, $labels);
    }

    /**
     * Препроцесинг і векторизація текстових даних
     */
    protected function applyPreprocessing(Labeled $dataset): void
    {
        $dataset->apply(new TextNormalizer());
        $dataset->apply(new WordTokenizer());
        $dataset->apply(new TfIdfTransformer($this->vectorSize));
    }

    /**
     * Формування архітектури нейронної мережі
     */
    protected function buildNetwork(): Backpropagation
    {
        return new Backpropagation(
            [
                new Dense($this->vectorSize),
                new ReLU(),
                new Dropout(0.25),

                new Dense(256),
                new ReLU(),
                new Dropout(0.3),

                new Dense(128),
                new ReLU(),

                new Dense(3),
                new Softmax(),
            ],
            new Adam(0.0008)
        );
    }

    /**
     * Збереження навченої моделі
     */
    protected function persistModel(Backpropagation $network): void
    {
        $model = new PersistentModel(
            $network,
            new Filesystem($this->modelPath)
        );

        $model->save();
    }

    /**
     * Збереження метаданих навчання
     */
    protected function storeTrainingMetadata(Labeled $dataset): void
    {
        $meta = \R::dispense('ai_models');

        $meta->trained_at     = date('Y-m-d H:i:s');
        $meta->samples_count  = count($dataset->samples());
        $meta->vector_size    = $this->vectorSize;
        $meta->architecture   = 'Dense-256-128-Softmax';
        $meta->optimizer      = 'Adam';
        $meta->learning_rate  = 0.0008;

        \R::store($meta);
    }

    /**
     * Інференс — отримання результату з навченої моделі
     */
    public function predict(string $text): array
    {
        if (!file_exists($this->modelPath)) {
            throw new \RuntimeException('AI модель не ініціалізована');
        }

        $model = new PersistentModel(
            null,
            new Filesystem($this->modelPath)
        );

        $model->load();

        $dataset = new Labeled([$text], ['_']);
        $this->applyPreprocessing($dataset);

        $prediction = $model->predict($dataset);
        $proba      = $model->proba($dataset);

        return [
            'label'       => $prediction[0],
            'confidence'  => max($proba[0]),
            'distribution'=> $proba[0],
        ];
    }
}
