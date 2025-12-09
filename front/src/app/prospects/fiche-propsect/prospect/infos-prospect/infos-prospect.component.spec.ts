import { ComponentFixture, TestBed } from '@angular/core/testing';

import { InfosProspectComponent } from './infos-prospect.component';

describe('InfosProspectComponent', () => {
  let component: InfosProspectComponent;
  let fixture: ComponentFixture<InfosProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [InfosProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(InfosProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
