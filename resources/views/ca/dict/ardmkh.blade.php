<x-ardmkh-list
    module="CA"
    :rows="$rows"
    :create-url="simbaroute('ca.dict.ardmkh.create')"
    edit-url="ca.dict.ardmkh.edit"
    empty-msg="Không tìm thấy nhân viên nào."
    :show-rename-modal="$showRenameModal ?? false"
    :rename-old-ma="$renameOldMa ?? ''"
    :rename-new-ma="$renameNewMa ?? ''"
    :rename-error="$renameError ?? null"
/>
