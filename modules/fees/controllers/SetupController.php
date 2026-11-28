<?php

namespace app\modules\fees\controllers;

use Yii;
use app\modules\fees\models\FeeHead;
use app\modules\fees\models\FeeInstallmentTemplate;
use app\modules\fees\models\FeeStructure;
use app\modules\fees\models\FeeStructureItem;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

/**
 * Stage 1 — Fee Setup: Fee Heads, Fee Structures, Pricing Items, and Installment Templates.
 */
class SetupController extends BaseFeeController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'head-toggle' => ['post'],
                    'item-add' => ['post'],
                    'item-delete' => ['post'],
                    'template-add' => ['post'],
                    'template-delete' => ['post'],
                ],
            ],
        ]);
    }

    public function actionHeads($edit_id = null)
    {
        $model = $edit_id ? FeeHead::findOne((int) $edit_id) : new FeeHead();
        if ($model === null) {
            throw new NotFoundHttpException('Fee head not found.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Fee head saved successfully.');
            return $this->redirect(['heads']);
        }

        return $this->render('heads', [
            'model' => $model,
            'dataProvider' => new ActiveDataProvider([
                'query' => FeeHead::find()->orderBy(['status' => SORT_DESC, 'fee_head_code' => SORT_ASC]),
                'pagination' => ['pageSize' => 50],
            ]),
        ]);
    }

    public function actionHeadToggle($id)
    {
        $head = FeeHead::findOne((int) $id);
        if ($head === null) {
            throw new NotFoundHttpException('Fee head not found.');
        }
        $head->status = ((int) $head->status === 1) ? 0 : 1;
        $head->save(false);
        Yii::$app->session->setFlash('success', 'Fee head status updated.');
        return $this->redirect(['heads']);
    }

    public function actionStructures()
    {
        $query = FeeStructure::find()
            ->with(['course', 'batch', 'activeItems', 'activeTemplates'])
            ->orderBy(['id' => SORT_DESC]);

        return $this->render('structures', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => $this->module->pageSize],
            ]),
            'lists' => $this->module->resolveLists(),
        ]);
    }

    public function actionStructureCreate()
    {
        $lists = $this->module->resolveLists();
        $model = new FeeStructure([
            'academic_session_id' => !empty($lists['academic_session'])
                ? (int) array_key_first($lists['academic_session'])
                : (int) date('Y'),
            'effective_from' => date('Y-m-d'),
            'currency_code' => 'INR',
            'fee_model' => FeeStructure::MODEL_BOTH,
            'status' => 1,
        ]);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Fee structure created. Configure fee head items and installment schedule below.');
            return $this->redirect(['structure-view', 'id' => $model->id]);
        }

        return $this->render('structure-form', [
            'model' => $model,
            'lists' => $lists,
            'placementMeta' => $this->module->resolvePlacementMeta(),
        ]);
    }

    public function actionStructureUpdate($id)
    {
        $model = $this->findStructure($id);
        $lists = $this->module->resolveLists();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Fee structure updated.');
            return $this->redirect(['structure-view', 'id' => $model->id]);
        }

        return $this->render('structure-form', [
            'model' => $model,
            'lists' => $lists,
            'placementMeta' => $this->module->resolvePlacementMeta(),
        ]);
    }

    public function actionStructureView($id)
    {
        $structure = $this->findStructure($id);
        $itemModel = new FeeStructureItem(['fee_structure_id' => $structure->id]);
        $nextNo = count($structure->templates) + 1;
        $templateModel = new FeeInstallmentTemplate([
            'fee_structure_id' => $structure->id,
            'installment_no' => $nextNo,
            'installment_name' => 'Installment ' . $nextNo,
            'due_offset_days' => ($nextNo - 1) * 30,
        ]);

        return $this->render('structure-view', [
            'structure' => $structure,
            'itemModel' => $itemModel,
            'templateModel' => $templateModel,
            'lists' => $this->module->resolveLists(),
        ]);
    }

    public function actionItemAdd($structure_id)
    {
        $structure = $this->findStructure($structure_id);
        $item = new FeeStructureItem(['fee_structure_id' => $structure->id]);

        if ($item->load(Yii::$app->request->post())) {
            $item->fee_structure_id = $structure->id;
            if ($item->save()) {
                Yii::$app->session->setFlash('success', 'Fee item added to pricing plan.');
            } else {
                Yii::$app->session->setFlash('error', implode(' ', $item->getFirstErrors()));
            }
        }

        return $this->redirect(['structure-view', 'id' => $structure->id]);
    }

    public function actionItemDelete($id)
    {
        $item = FeeStructureItem::findOne((int) $id);
        if ($item === null) {
            throw new NotFoundHttpException('Structure item not found.');
        }
        $sId = $item->fee_structure_id;
        $item->delete();
        Yii::$app->session->setFlash('success', 'Fee structure item removed.');
        return $this->redirect(['structure-view', 'id' => $sId]);
    }

    public function actionTemplateAdd($structure_id)
    {
        $structure = $this->findStructure($structure_id);
        $tpl = new FeeInstallmentTemplate(['fee_structure_id' => $structure->id]);

        if ($tpl->load(Yii::$app->request->post())) {
            $tpl->fee_structure_id = $structure->id;
            if ($tpl->save()) {
                Yii::$app->session->setFlash('success', 'Installment template added.');
            } else {
                Yii::$app->session->setFlash('error', implode(' ', $tpl->getFirstErrors()));
            }
        }

        return $this->redirect(['structure-view', 'id' => $structure->id]);
    }

    public function actionTemplateDelete($id)
    {
        $tpl = FeeInstallmentTemplate::findOne((int) $id);
        if ($tpl === null) {
            throw new NotFoundHttpException('Installment template not found.');
        }
        $sId = $tpl->fee_structure_id;
        try {
            $tpl->delete();
            Yii::$app->session->setFlash('success', 'Installment template removed.');
        } catch (\Throwable $e) {
            $tpl->status = 0;
            $tpl->save(false);
            Yii::$app->session->setFlash('warning', 'Template is referenced by student demands, so it was marked inactive instead of deleted.');
        }
        return $this->redirect(['structure-view', 'id' => $sId]);
    }

    private function findStructure($id): FeeStructure
    {
        $model = FeeStructure::find()
            ->with(['course', 'batch', 'items.feeHead', 'activeItems.feeHead', 'templates', 'activeTemplates'])
            ->where(['id' => (int) $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Fee structure not found.');
        }

        return $model;
    }
}
