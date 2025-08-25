<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-title">
        <i class="fas fa-plus-circle"></i>
        <span>Tambah Data Prize</span>
    </div>

    <div class="form-card">
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>" />
            <input type="hidden" name="manual" value="1" />
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
            
            <div class="form-group">
                <label for="draw_date"><i class="far fa-calendar-alt"></i> Tanggal Undian</label>
                <input type="date" id="draw_date" name="draw_date" class="form-control" required 
                       value="<?= htmlspecialchars($editData['draw_date'] ?? $nowDate) ?>" />
            </div>
            
            <div class="form-group">
                <label for="draw_time"><i class="far fa-clock"></i> Waktu Undian</label>
                <input type="time" id="draw_time" name="draw_time" class="form-control" required 
                       value="<?= htmlspecialchars($editData['draw_time'] ?? $nowTime) ?>" />
            </div>
            
            <div class="form-group">
                <label for="prize_type"><i class="fas fa-award"></i> Jenis Prize</label>
                <select id="prize_type" name="prize_type" class="form-control" required>
                    <option value="">-- Pilih Prize --</option>
                    <option value="prize1" <?= (isset($editData['prize_type']) && $editData['prize_type'] === 'prize1') ? 'selected' : '' ?>>Prize 1</option>
                    <option value="prize2" <?= (isset($editData['prize_type']) && $editData['prize_type'] === 'prize2') ? 'selected' : '' ?>>Prize 2</option>
                    <option value="prize3" <?= (isset($editData['prize_type']) && $editData['prize_type'] === 'prize3') ? 'selected' : '' ?>>Prize 3</option>
                </select>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-hashtag"></i> Angka Prize</label>
                <div class="number-grid">
                    <input type="text" name="num1" class="form-control number-input" required maxlength="2" 
                           value="<?= $editData ? explode(',', $editData['numbers'])[0] : '' ?>" />
                    <input type="text" name="num2" class="form-control number-input" required maxlength="2" 
                           value="<?= $editData ? explode(',', $editData['numbers'])[1] : '' ?>" />
                    <input type="text" name="num3" class="form-control number-input" required maxlength="2" 
                           value="<?= $editData ? explode(',', $editData['numbers'])[2] : '' ?>" />
                    <input type="text" name="num4" class="form-control number-input" required maxlength="2" 
                           value="<?= $editData ? explode(',', $editData['numbers'])[3] : '' ?>" />
                </div>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <?= $editData ? 'Update Data' : 'Simpan Data' ?>
                </button>
                
                <?php if ($editData): ?>
                <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-outline">
                    <i class="fas fa-times"></i> Batal
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>