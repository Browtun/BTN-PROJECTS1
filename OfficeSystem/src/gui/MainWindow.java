package gui;

import java.awt.*;
import java.util.*;
import javax.swing.*;
import javax.swing.table.*;
import model.*;

public class MainWindow extends JFrame {
    private JTabbedPane tabbedPane;
    private java.util.List<Equipment> equipmentList;
    private java.util.List<BorrowRecord> borrowRecords;
    private java.util.List<BorrowHistory> borrowHistory;
    private DefaultTableModel borrowTableModel;
    private DefaultTableModel statusTableModel;
    private DefaultTableModel returnTableModel;  // เพิ่มตัวแปรสำหรับตาราง Return
    private JTextField empIdField;
    private JTextField searchField;
    private JTable statusTable;
    private JLabel depositLabel;
    private double totalDeposits = 0;

    public MainWindow() {
        setTitle("Office Equipment Management System");
        setSize(1200, 700);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        
        try {
            UIManager.setLookAndFeel(UIManager.getSystemLookAndFeelClassName());
        } catch (Exception e) {
            e.printStackTrace();
        }
        
        equipmentList = new ArrayList<>();
        borrowRecords = new ArrayList<>();
        borrowHistory = new ArrayList<>();
        
        initData();
        initComponents();
        updateTables();
        setLocationRelativeTo(null);
    }

    private void initData() {
        equipmentList.add(new ComputerEquipment("C001", "Notebook Dell XPS"));
        equipmentList.add(new ComputerEquipment("C002", "Notebook Lenovo ThinkPad"));
        equipmentList.add(new GeneralEquipment("G001", "EPSON Projector"));
        equipmentList.add(new GeneralEquipment("G002", "Meeting Room Screen"));
    }

    private void initComponents() {
        setLayout(new BorderLayout());
        
        // Create toolbar
        add(createToolBar(), BorderLayout.NORTH);
        
        // Create tabbed pane
        tabbedPane = new JTabbedPane();
        tabbedPane.addTab("Borrow Equipment", createBorrowPanel());
        tabbedPane.addTab("Return Equipment", createReturnPanel());
        tabbedPane.addTab("Equipment Status", createStatusPanel());
        tabbedPane.addTab("Borrow History", createHistoryPanel());
        add(tabbedPane, BorderLayout.CENTER);
        
        // Create deposit label
        depositLabel = new JLabel("Total Deposits: ฿" + totalDeposits);
        depositLabel.setBorder(BorderFactory.createEmptyBorder(5, 10, 5, 10));
        add(depositLabel, BorderLayout.SOUTH);
    }

    private JToolBar createToolBar() {
        JToolBar toolBar = new JToolBar();
        toolBar.setFloatable(false);

        searchField = new JTextField(20);
        searchField.putClientProperty("JTextField.placeholderText", "Search equipment or employee...");
        
        JButton searchButton = new JButton("Search");
        searchButton.addActionListener(e -> performSearch());

        toolBar.add(new JLabel("Search: "));
        toolBar.add(searchField);
        toolBar.add(searchButton);

        return toolBar;
    }

    private JPanel createBorrowPanel() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        // Form Panel
        JPanel formPanel = new JPanel(new GridLayout(3, 2, 5, 5));
        formPanel.add(new JLabel("Employee ID:"));
        empIdField = new JTextField();
        formPanel.add(empIdField);
        
        formPanel.add(new JLabel("Select Equipment:"));
        JComboBox<Equipment> equipmentCombo = new JComboBox<>(equipmentList.toArray(new Equipment[0]));
        formPanel.add(equipmentCombo);

        JButton borrowButton = new JButton("Borrow");
        borrowButton.addActionListener(e -> handleBorrow((Equipment)equipmentCombo.getSelectedItem()));
        formPanel.add(borrowButton);

        // Borrow Table
        String[] columns = {"Record ID", "Employee ID", "Equipment", "Borrow Date", "Status"};
        borrowTableModel = new DefaultTableModel(columns, 0);
        JTable borrowTable = new JTable(borrowTableModel);
        
        panel.add(formPanel, BorderLayout.NORTH);
        panel.add(new JScrollPane(borrowTable), BorderLayout.CENTER);
        
        return panel;
    }

    private JPanel createReturnPanel() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));
    
        String[] columns = {"Record ID", "Employee ID", "Equipment", "Borrow Date", "Status"};
        returnTableModel = new DefaultTableModel(columns, 0) {
            @Override
            public boolean isCellEditable(int row, int column) {
                return false;
            }
        };
        
        JTable returnTable = new JTable(returnTableModel);
        returnTable.setSelectionMode(ListSelectionModel.SINGLE_SELECTION);
        
        JButton returnButton = new JButton("Return Selected Equipment");
        returnButton.addActionListener(e -> {
            int row = returnTable.getSelectedRow();
            if (row >= 0) {
                String recordId = (String)returnTable.getValueAt(row, 0);
                for (BorrowRecord record : borrowRecords) {
                    if (record.getRecordId().equals(recordId)) {
                        Equipment equipment = record.getBorrowedItems().get(0);
                        handleReturn(record, equipment);
                        break;
                    }
                }
            } else {
                showError("Please select equipment to return");
            }
        });
    
        panel.add(new JScrollPane(returnTable), BorderLayout.CENTER);
        panel.add(returnButton, BorderLayout.SOUTH);
        
        return panel;
    }
    

    private JPanel createStatusPanel() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        String[] columns = {"Equipment ID", "Name", "Type", "Status"};
        statusTableModel = new DefaultTableModel(columns, 0);
        statusTable = new JTable(statusTableModel);
        
        panel.add(new JScrollPane(statusTable), BorderLayout.CENTER);
        
        return panel;
    }

    private JPanel createHistoryPanel() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));
    
        String[] columns = {"Record ID", "Employee ID", "Equipment", "Borrow Date", "Return Date", "Status"};
        DefaultTableModel historyTableModel = new DefaultTableModel(columns, 0) {
            @Override
            public boolean isCellEditable(int row, int column) {
                return false;
            }
        };
        
        // เพิ่มข้อมูลในตาราง
        for (BorrowHistory history : borrowHistory) {
            historyTableModel.addRow(new Object[]{
                history.getRecordId(),
                history.getEmployeeId(),
                history.getEquipment().getName(),
                history.getBorrowDate(),
                history.getReturnDate() != null ? history.getReturnDate() : "Not returned",
                history.getReturnDate() != null ? "Returned" : "Borrowed"
            });
        }
    
        JTable historyTable = new JTable(historyTableModel);
        historyTable.setSelectionMode(ListSelectionModel.SINGLE_SELECTION);
        
        // เพิ่มปุ่มรีเฟรช
        JButton refreshButton = new JButton("Refresh History");
        refreshButton.addActionListener(e -> updateHistoryTable(historyTable));
    
        panel.add(new JScrollPane(historyTable), BorderLayout.CENTER);
        panel.add(refreshButton, BorderLayout.SOUTH);
        
        return panel;
    }

    private void updateHistoryTable(JTable historyTable) {
        DefaultTableModel model = (DefaultTableModel) historyTable.getModel();
        model.setRowCount(0); // ล้างข้อมูลเดิม
        
        for (BorrowHistory history : borrowHistory) {
            model.addRow(new Object[]{
                history.getRecordId(),
                history.getEmployeeId(),
                history.getEquipment().getName(),
                history.getBorrowDate(),
                history.getReturnDate() != null ? history.getReturnDate() : "Not returned",
                history.getReturnDate() != null ? "Returned" : "Borrowed"
            });
        }
    }

    private void handleBorrow(Equipment equipment) {
        String empId = empIdField.getText();
        if (empId.isEmpty() || equipment == null) {
            showError("Please fill in all fields");
            return;
        }

        if (!equipment.isAvailable()) {
            showError("Equipment is not available");
            return;
        }

        if (equipment instanceof ComputerEquipment) {
            int option = JOptionPane.showConfirmDialog(this,
                "This equipment requires ฿50 deposit. Continue?",
                "Deposit Required",
                JOptionPane.YES_NO_OPTION);
            
            if (option == JOptionPane.YES_OPTION) {
                totalDeposits += 50;
                depositLabel.setText("Total Deposits: ฿" + totalDeposits);
                ((ComputerEquipment) equipment).setDepositPaid(true);
            } else {
                return;
            }
        }

        String recordId = "B" + String.format("%03d", borrowRecords.size() + 1);
        BorrowRecord record = new BorrowRecord(recordId, empId);
        record.addItem(equipment);
        borrowRecords.add(record);

        borrowHistory.add(new BorrowHistory(
            recordId,
            empId,
            equipment,
            new Date(),
            null
        ));

        showSuccess("Equipment borrowed successfully!");
        updateTables();
        empIdField.setText("");
    }

    private void handleReturn(BorrowRecord record, Equipment equipment) {
        record.returnItem(equipment);
        
        if (equipment instanceof ComputerEquipment && 
            ((ComputerEquipment) equipment).isDepositPaid()) {
            totalDeposits -= 50;
            depositLabel.setText("Total Deposits: ฿" + totalDeposits);
            ((ComputerEquipment) equipment).setDepositPaid(false);
        }

        for (BorrowHistory hist : borrowHistory) {
            if (hist.getRecordId().equals(record.getRecordId()) &&
                hist.getEquipment().equals(equipment)) {
                hist.setReturnDate(new Date());
                break;
            }
        }

        showSuccess("Equipment returned successfully!");
        updateTables();
    }

    private void performSearch() {
        String searchTerm = searchField.getText().toLowerCase();
        TableRowSorter<TableModel> sorter = new TableRowSorter<>(statusTable.getModel());
        
        if (searchTerm.length() == 0) {
            statusTable.setRowSorter(null);
        } else {
            sorter.setRowFilter(RowFilter.regexFilter("(?i)" + searchTerm));
            statusTable.setRowSorter(sorter);
        }
    }

    private void updateTables() {
        // อัพเดตตาราง Borrow
        borrowTableModel.setRowCount(0);
        for (BorrowRecord record : borrowRecords) {
            for (Equipment equipment : record.getBorrowedItems()) {
                borrowTableModel.addRow(new Object[]{
                    record.getRecordId(),
                    record.getEmployeeId(),
                    equipment.getName(),
                    record.getBorrowDate(),
                    equipment.getStatus()
                });
            }
        }
    
        // อัพเดตตาราง Return
        returnTableModel.setRowCount(0);
        for (BorrowRecord record : borrowRecords) {
            for (Equipment equipment : record.getBorrowedItems()) {
                if (equipment.getStatus().equals("Borrowed")) {
                    returnTableModel.addRow(new Object[]{
                        record.getRecordId(),
                        record.getEmployeeId(),
                        equipment.getName(),
                        record.getBorrowDate(),
                        equipment.getStatus()
                    });
                }
            }
        }
    
        // อัพเดตตาราง Status
        statusTableModel.setRowCount(0);
        for (Equipment equipment : equipmentList) {
            statusTableModel.addRow(new Object[]{
                equipment.getId(),
                equipment.getName(),
                equipment.getType(),
                equipment.getStatus()
            });
        }
    
        // อัพเดตตาราง History (ถ้ามี)
        if (borrowHistory != null && !borrowHistory.isEmpty()) {
            for (Component comp : tabbedPane.getComponents()) {
                if (comp instanceof JPanel) {
                    Component[] components = ((JPanel) comp).getComponents();
                    for (Component inner : components) {
                        if (inner instanceof JScrollPane) {
                            JViewport viewport = ((JScrollPane) inner).getViewport();
                            if (viewport.getView() instanceof JTable) {
                                JTable table = (JTable) viewport.getView();
                                if (table.getModel().getColumnCount() == 6) { // History table
                                    DefaultTableModel model = (DefaultTableModel) table.getModel();
                                    model.setRowCount(0);
                                    for (BorrowHistory history : borrowHistory) {
                                        model.addRow(new Object[]{
                                            history.getRecordId(),
                                            history.getEmployeeId(),
                                            history.getEquipment().getName(),
                                            history.getBorrowDate(),
                                            history.getReturnDate() != null ? 
                                                history.getReturnDate() : "Not returned",
                                            history.getReturnDate() != null ? 
                                                "Returned" : "Borrowed"
                                        });
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    private void showSuccess(String message) {
        JOptionPane.showMessageDialog(this,
            message,
            "Success",
            JOptionPane.INFORMATION_MESSAGE);
    }

    private void showError(String message) {
        JOptionPane.showMessageDialog(this,
            message,
            "Error",
            JOptionPane.ERROR_MESSAGE);
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            MainWindow window = new MainWindow();
            window.setVisible(true);
        });
    }
}