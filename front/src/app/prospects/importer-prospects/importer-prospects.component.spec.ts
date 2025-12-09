import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ImporterProspectsComponent } from './importer-prospects.component';

describe('ImporterProspectsComponent', () => {
  let component: ImporterProspectsComponent;
  let fixture: ComponentFixture<ImporterProspectsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ImporterProspectsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ImporterProspectsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
