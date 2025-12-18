<?php

function setToast($type = 'success', $message = '')
{
    session()->setFlashdata('toast', [
        'type' => $type,
        'message' => $message
    ]);
}
